#include <iostream>
#include <sqlite3.h>

static int callback(void *NotUsed, int argc, char **argv, char **azColName)
{
    std::cout << "| ";
    for (int i = 0; i < argc; i++)
    {
        std::cout << azColName[i] << ": " << argv[i] << " | ";
    }
    std::cout << "\n";
    return 0;
}

int main()
{
    sqlite3 *db;
    char *errMsg = 0;

    int rc = sqlite3_open("stack_data.db", &db);
    if (rc)
    {
        std::cerr << "Can't open database: " << sqlite3_errmsg(db) << "\n";
        return rc;
    }

    const char *sql = "SELECT * FROM STACK_DATA;";
    rc = sqlite3_exec(db, sql, callback, 0, &errMsg);

    if (rc != SQLITE_OK)
    {
        std::cerr << "SQL error: " << errMsg << "\n";
        sqlite3_free(errMsg);
    }

    sqlite3_close(db);
    return 0;
}