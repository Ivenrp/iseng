#ifndef VECTOR_STACK_H
#define VECTOR_STACK_H

#include <vector>
#include <stdexcept>
#include <iostream>

template <typename T>
class VectorStack {
private:
    std::vector<T> data;

public:
    // Constructor (bisa kosong)
    VectorStack() {}

    // Push menggunakan metode vector
    void Push(const T& item) {
        data.push_back(item); // vector menangani alokasi memori secara otomatis
    }

    // Pop menggunakan metode vector
    void Pop(T& item) {
        if (data.empty()) {
            throw std::underflow_error("Stack kosong, tidak bisa Pop!");
        }
        item = data.back();
        data.pop_back();
    }

    T Peek() const {
        if (data.empty()) {
            throw std::underflow_error("Stack kosong, tidak bisa Peek!");
        }
        return data.back();
    }

    bool isEmpty() const {
        return data.empty();
    }
    
    size_t LenStack() const {
        return data.size();
    }
};

#endif // VECTOR_STACK_H