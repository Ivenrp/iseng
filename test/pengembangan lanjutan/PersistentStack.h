#ifndef PERSISTENT_STACK_H
#define PERSISTENT_STACK_H

#include <string>
#include <vector>
#include "sqlite3.h" // Header untuk SQLite

class PersistentStack {
private:
    int stackId;
    std::vector<int> data_runtime; // Data di memori saat program berjalan
    sqlite3* db; // Database handle

    void executeSQL(const std::string& sql);

public:
    PersistentStack(int id, const std::string& db_name);
    ~PersistentStack();

    void Push(int item);
    int Pop();
    
    // Metode untuk sinkronisasi dengan DB
    void saveState(); // Menyimpan seluruh state ke DB
    void loadState(); // Memuat state dari DB
};

#endif // PERSISTENT_STACK_H