#include <iostream>
#include <string>
#include "TStack.h"
#include "VectorStack.h"
#include "PersistentStack.h"

void demoTStack() {
    std::cout << "--- Demo 1: Generalisasi dengan Template & Exceptions (TStack) ---" << std::endl;
    try {
        // Stack untuk Integer
        TStack<int> intStack(3);
        intStack.Push(10);
        intStack.Push(20);
        std::cout << "Peek intStack: " << intStack.Peek() << std::endl;
        
        // Stack untuk String
        TStack<std::string> stringStack(2);
        stringStack.Push("Halo");
        stringStack.Push("Dunia");
        
        // Memicu exception overflow
        std::cout << "Mencoba push ke stringStack yang penuh..." << std::endl;
        stringStack.Push("!"); 
        
    } catch (const std::exception& e) {
        std::cerr << "Exception tertangkap: " << e.what() << std::endl;
    }
    std::cout << std::endl;
}

void demoVectorStack() {
    std::cout << "--- Demo 2: Optimasi Memori dengan std::vector (VectorStack) ---" << std::endl;
    VectorStack<double> vStack;
    std::cout << "Push 3.14 dan 2.71" << std::endl;
    vStack.Push(3.14);
    vStack.Push(2.71);
    std::cout << "Panjang stack: " << vStack.LenStack() << std::endl;
    double item;
    vStack.Pop(item);
    std::cout << "Pop item: " << item << std::endl;
    std::cout << "Panjang stack sekarang: " << vStack.LenStack() << std::endl;
    std::cout << std::endl;
}

void demoPersistentStack() {
    std::cout << "--- Demo 3: Persistensi Objek dengan SQLite (PersistentStack) ---" << std::endl;
    try {
        // Buat atau load stack dengan ID 1
        PersistentStack pStack(1, "stack_data.db");

        // Tambah beberapa item baru di sesi ini
        std::cout << "Push 100, 200, 300 ke memori..." << std::endl;
        pStack.Push(100);
        pStack.Push(200);
        pStack.Push(300);

        std::cout << "Pop item terakhir dari memori: " << pStack.Pop() << std::endl;

        // Simpan state terakhir ke database sebelum program keluar
        pStack.saveState();

    } catch(const std::exception& e) {
        std::cerr << "Error pada PersistentStack: " << e.what() << std::endl;
    }
    std::cout << "Program selesai. Jalankan lagi untuk melihat data yang di-load dari database." << std::endl;
}


int main() {
    demoTStack();
    demoVectorStack();
    demoPersistentStack();
    
    return 0;
}