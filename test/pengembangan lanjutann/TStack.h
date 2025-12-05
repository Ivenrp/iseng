#ifndef TSTACK_H
#define TSTACK_H

#include <stdexcept>
#include <iostream>

template <typename T>
class TStack {
private:
    T* data;
    int size;
    int topStack;

    bool isEmpty() const {
        return topStack == 0;
    }

    bool isFull() const {
        return topStack == size;
    }

public:
    // Constructor dengan ukuran default
    TStack(int s = 10) : size(s), topStack(0) {
        if (s <= 0) {
            throw std::invalid_argument("Ukuran stack harus positif.");
        }
        data = new T[size];
    }

    // Destructor
    ~TStack() {
        delete[] data;
    }

    // Push dengan exception handling
    void Push(const T& item) {
        if (isFull()) {
            throw std::overflow_error("Stack penuh, tidak bisa Push!");
        }
        data[topStack] = item;
        topStack++;
    }

    // Pop dengan exception handling
    void Pop(T& item) {
        if (isEmpty()) {
            throw std::underflow_error("Stack kosong, tidak bisa Pop!");
        }
        topStack--;
        item = data[topStack];
    }

    // Metode tambahan untuk melihat elemen teratas tanpa menghapus
    T Peek() const {
        if (isEmpty()) {
            throw std::underflow_error("Stack kosong, tidak bisa Peek!");
        }
        return data[topStack - 1];
    }
    
    int LenStack() const {
        return topStack;
    }
};

#endif // TSTACK_H