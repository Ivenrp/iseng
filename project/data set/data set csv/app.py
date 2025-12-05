import sqlite3
import json
from datetime import datetime
from werkzeug.security import generate_password_hash, check_password_hash
from flask import Flask, render_template, request, redirect, url_for, flash, session, g, jsonify
import pandas as pd
import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DB_PATH = os.path.join(BASE_DIR, 'database.db')
RULES_PATH = os.path.join(BASE_DIR, 'aturan.json')

app = Flask(__name__)
app.secret_key = 'ganti_dengan_secret_key_rahasia'  # ganti sebelum deployment

# -------------------------
# Database helper
# -------------------------
def get_db():
    db = getattr(g, '_database', None)
    if db is None:
        db = g._database = sqlite3.connect(DB_PATH)
        db.row_factory = sqlite3.Row
    return db

def init_db():
    conn = sqlite3.connect(DB_PATH)
    c = conn.cursor()
    c.execute('''
    CREATE TABLE IF NOT EXISTS submissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        math INTEGER,
        reading INTEGER,
        writing INTEGER,
        interest TEXT,
        recommendation TEXT,
        explanation TEXT,
        created_at TEXT
    )
    ''')
    c.execute('''
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password_hash TEXT
    )
    ''')
    # create default admin if not exists
    c.execute("SELECT * FROM users WHERE username='admin'")
    if c.fetchone() is None:
        pwdhash = generate_password_hash('admin123')  # ubah password awal
        c.execute("INSERT INTO users (username, password_hash) VALUES (?, ?)", ('admin', pwdhash))
    conn.commit()
    conn.close()

@app.teardown_appcontext
def close_connection(exception):
    db = getattr(g, '_database', None)
    if db is not None:
        db.close()

# -------------------------
# rules engine
# -------------------------
def load_rules():
    with open(RULES_PATH, 'r', encoding='utf-8') as f:
        return json.load(f)['rules']

def evaluate_rules(rules, data):
    """
    data: dict with keys 'math','reading','writing','interest'
    returns: (best_conclusion, explanation, matched_rules_list)
    We'll use simple first-match or highest-score approach.
    """
    matched = []
    for rule in rules:
        ok = True
        for cond in rule['conditions']:
            field = cond['field']
            op = cond['op']
            val = cond['value']
            left = data.get(field)
            # normalize types
            if isinstance(val, (int, float)):
                try:
                    left_val = float(left)
                except:
                    ok = False
                    break
            else:
                left_val = left
            # evaluate
            if op == '==':
                if not (str(left_val) == str(val)):
                    ok = False; break
            elif op == '>':
                if not (float(left_val) > float(val)):
                    ok = False; break
            elif op == '<':
                if not (float(left_val) < float(val)):
                    ok = False; break
            else:
                ok = False; break
        if ok:
            matched.append(rule)
    # choose best matched: simplest take first; you can change to highest conditions matched
    if matched:
        rule = matched[0]
        return rule['conclusion'], rule.get('explanation',''), matched
    # fallback heuristic: use simple logic
    if float(data.get('math',0)) > 75 and data.get('interest')=='sains':
        return 'Teknik / Informatika', 'Heuristic: math tinggi + interest sains', []
    if float(data.get('writing',0)) > 75 and data.get('interest')=='bahasa':
        return 'Komunikasi / Sastra', 'Heuristic: writing tinggi + interest bahasa', []
    return 'Umum / Manajemen', 'Heuristic default', []

# -------------------------
# routes
# -------------------------
@app.route('/', methods=['GET','POST'])
def index():
    hasil = None
    explanation = ''
    if request.method == 'POST':
        try:
            math = int(request.form['math'])
            reading = int(request.form['reading'])
            writing = int(request.form['writing'])
            interest = request.form['interest']
        except Exception as e:
            flash('Input tidak valid', 'danger')
            return redirect(url_for('index'))

        rules = load_rules()
        conclusion, explanation, matched = evaluate_rules(rules, {
            'math': math, 'reading': reading, 'writing': writing, 'interest': interest
        })

        # simpan ke DB
        conn = get_db()
        cur = conn.cursor()
        cur.execute('''
            INSERT INTO submissions (math, reading, writing, interest, recommendation, explanation, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ''', (math, reading, writing, interest, conclusion, explanation, datetime.utcnow().isoformat()))
        conn.commit()

        hasil = conclusion

        # kirim data ke template: hasil + explain + matched rules
        matched_ids = [r['id'] for r in matched]
        return render_template('index.html', hasil=hasil, explanation=explanation, matched=matched_ids)

    return render_template('index.html', hasil=hasil)

# -------------------------
# Admin & auth
# -------------------------
def is_logged_in():
    return session.get('user') is not None

@app.route('/login', methods=['GET','POST'])
def login():
    if request.method == 'POST':
        uname = request.form['username']
        pwd = request.form['password']
        conn = get_db()
        cur = conn.cursor()
        cur.execute("SELECT * FROM users WHERE username = ?", (uname,))
        row = cur.fetchone()
        if row and check_password_hash(row['password_hash'], pwd):
            session['user'] = uname
            flash('Login berhasil', 'success')
            return redirect(url_for('admin'))
        else:
            flash('Login gagal', 'danger')
            return redirect(url_for('login'))
    return render_template('login.html')

@app.route('/logout')
def logout():
    session.pop('user', None)
    return redirect(url_for('index'))

@app.route('/admin')
def admin():
    if not is_logged_in():
        return redirect(url_for('login'))
    conn = get_db()
    cur = conn.cursor()
    cur.execute("SELECT * FROM submissions ORDER BY created_at DESC LIMIT 200")
    rows = cur.fetchall()
    # convert to list of dict
    data = [dict(ix) for ix in rows]
    return render_template('admin.html', submissions=data)

@app.route('/data')
def data_table():
    if not is_logged_in():
        return redirect(url_for('login'))
    conn = get_db()
    cur = conn.cursor()
    cur.execute("SELECT * FROM submissions ORDER BY created_at DESC")
    rows = cur.fetchall()
    data = [dict(ix) for ix in rows]
    return render_template('data_table.html', submissions=data)

@app.route('/api/stats')
def api_stats():
    # return aggregated stats for charts
    conn = get_db()
    cur = conn.cursor()
    cur.execute("SELECT COUNT(*) as cnt FROM submissions")
    total = cur.fetchone()['cnt']
    df = pd.read_sql_query("SELECT recommendation, COUNT(*) as cnt FROM submissions GROUP BY recommendation", get_db())
    result = {"total": total, "by_recommendation": df.to_dict(orient='records')}
    return jsonify(result)

# -------------------------
# init
# -------------------------
if __name__ == '__main__':
    init_db()
    app.run(debug=True)
