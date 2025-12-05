#include "PersistentStack.h"
#include <iostream>

// Constructor: membuka koneksi DB dan membuat tabel jika belum ada
PersistentStack::PersistentStack(int id, const std::string& db_name) : stackId(id), db(nullptr) {
    if (sqlite3_open(db_name.c_str(), &db)) {
        throw std::runtime_error("Tidak bisa membuka database: " + std::string(sqlite3_errmsg(db)));
    }

    std::string sql = "CREATE TABLE IF NOT EXISTS STACK_DATA(" \
                      "STACK_ID INT NOT NULL," \
                      "ITEM_ORDER INT NOT NULL," \
                      "VALUE INT NOT NULL," \
                      "PRIMARY KEY (STACK_ID, ITEM_ORDER));";
    executeSQL(sql);
    loadState(); // Langsung load data lama jika ada
}

// Destructor: menutup koneksi DB
PersistentStack::~PersistentStack() {
    if (db) {
        sqlite3_close(db);
    }
}

void PersistentStack::executeSQL(const std::string& sql) {
    char* zErrMsg = 0;
    int rc = sqlite3_exec(db, sql.c_str(), 0, 0, &zErrMsg);
    if (rc != SQLITE_OK) {
        std::string errorMsg = zErrMsg;
        sqlite3_free(zErrMsg);
        throw std::runtime_error("SQL error: " + errorMsg);
    }
}

// Push ke memori
void PersistentStack::Push(int item) {
    data_runtime.push_back(item);
}

// Pop dari memori
int PersistentStack::Pop() {
    if (data_runtime.empty()) {
        throw std::underflow_error("Stack kosong, tidak bisa Pop!");
    }
    int item = data_runtime.back();
    data_runtime.pop_back();
    return item;
}

// Menyimpan seluruh state dari memori ke DB
void PersistentStack::saveState() {
    // 1. Hapus state lama dari DB untuk stack ini
    std::string sql_delete = "DELETE FROM STACK_DATA WHERE STACK_ID = " + std::to_string(stackId) + ";";
    executeSQL(sql_delete);

    // 2. Insert state baru dari memori
    for (size_t i = 0; i < data_runtime.size(); ++i) {
        std::string sql_insert = "INSERT INTO STACK_DATA (STACK_ID, ITEM_ORDER, VALUE) VALUES ("
                               + std::to_string(stackId) + ", "
                               + std::to_string(i) + ", "
                               + std::to_string(data_runtime[i]) + ");";
        executeSQL(sql_insert);
    }
    std::cout << "[DB] State untuk Stack ID " << stackId << " telah disimpan." << std::endl;
}

// Memuat state dari DB ke memori
void PersistentStack::loadState() {
    data_runtime.clear();
    std::string sql = "SELECT VALUE FROM STACK_DATA WHERE STACK_ID = " + std::to_string(stackId) + " ORDER BY ITEM_ORDER ASC;";
    
    sqlite3_stmt* stmt;
    if (sqlite3_prepare_v2(db, sql.c_str(), -1, &stmt, 0) == SQLITE_OK) {
        while (sqlite3_step(stmt) == SQLITE_ROW) {
            data_runtime.push_back(sqlite3_column_int(stmt, 0));
        }
    }
    sqlite3_finalize(stmt);
    std::cout << "[DB] State untuk Stack ID " << stackId << " telah dimuat. " << data_runtime.size() << " item ditemukan." << std::endl;
}