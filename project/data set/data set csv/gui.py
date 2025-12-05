import tkinter as tk
from tkinter import ttk

def rekomendasi(math, reading, writing, interest):
    if math > 80 and interest == 'sains':
        return 'Teknik / Informatika'
    elif writing > 80 and interest == 'bahasa':
        return 'Komunikasi / Sastra'
    elif interest == 'seni':
        return 'Desain / DKV'
    else:
        return 'Umum / Manajemen'

def proses():
    math = int(entry_math.get())
    reading = int(entry_reading.get())
    writing = int(entry_writing.get())
    interest = combo_interest.get()

    hasil = rekomendasi(math, reading, writing, interest)
    label_hasil.config(text="Rekomendasi: " + hasil)

root = tk.Tk()
root.title("Sistem Pakar Rekomendasi Jurusan")
root.geometry("400x300")

tk.Label(root, text="Nilai Matematika").pack()
entry_math = tk.Entry(root)
entry_math.pack()

tk.Label(root, text="Nilai Membaca").pack()
entry_reading = tk.Entry(root)
entry_reading.pack()

tk.Label(root, text="Nilai Menulis").pack()
entry_writing = tk.Entry(root)
entry_writing.pack()

tk.Label(root, text="Minat").pack()
combo_interest = ttk.Combobox(root, values=["sains","bahasa","seni","umum"])
combo_interest.pack()

tk.Button(root, text="Proses", command=proses).pack(pady=10)

label_hasil = tk.Label(root, text="Rekomendasi: -", font=("Arial", 12))
label_hasil.pack()

root.mainloop()
