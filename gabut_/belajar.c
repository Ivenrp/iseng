#include <stddef.h>
#include <stdio.h>
#include <stdbool.h>

static inline bool cek(int angka)
{
    return (angka & 1) != 0;
}

int main()
{
    int angka[] = {0, 2, 3, 4, 5, 6, 7, 8, 9, 10};
    size_t panjang = sizeof(angka) / sizeof(angka[0]);
    for (size_t i = 0; i < panjang; ++i)
    {

        for (size_t i = 0; i < panjang; ++i)
        {
            int n = angka[i];
            printf("%3d adalah angka %s\n", n, cek(n) ? "ganjil" : "genap");
        }
    }
    return 0;
}