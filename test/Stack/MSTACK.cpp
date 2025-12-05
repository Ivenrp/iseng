#include <stdio.h>
#include "Stack.h"
// using namespace std;
int main()
{
  int nilx, i, Lent;
  // clrscr();

  Stack *ptr = new Stack(10); // Free store object, not automatic
  ptr->Push(2);               // Cara mengakses Free store object, sebagai LValue
  ptr->operator<<(3);         // Push dengan overloading operator
  ptr->operator<<(4);         // Push dengan overloading operator
  Lent = ptr->LenStack();
  printf("Panjang stack ptr : %d\n", Lent); // (1)
  for (i = 0; i < Lent; i++)
  {
    ptr->Pop(nilx);
    printf("nilai z : %d\n", nilx); // (2)
  }

  Stack z, o; // Automatoc Object
  z.Push(2);  //  Diakses dengan RValue
  z.Push(3);
  z.operator<<(4); // Push dengan overloading operator
  z << 5;          // Push dengan overloading operator
  o = z;
  Lent = z.LenStack();
  printf("Panjang stack z : %d\n", Lent);
  Lent = o.LenStack();
  printf("Panjang stack o : %d\n", Lent); // (3)

  for (i = 0; i < Lent; i++)
  {
    z >> (nilx);
    printf("nilai z : %d\n", nilx); // (4)
  }
  Stack x;
  x.Push(1);
  x.Push(2);
  Stack y = x;
  z = y;
  z << 2;
  z << 2;
  z << 1;
  Lent = x.LenStack();
  printf("Panjang stack x : %d\n", Lent);
  for (i = 0; i < Lent; i++)
  {
    x.Pop(nilx);
    printf("Nilai x: %d\n", nilx);
  }

  Lent = z.LenStack();
  printf("Panjang stack z : %d\n", Lent);
  for (i = 0; i <= Lent; i++)
  {
    z >> (nilx);
    printf("Nilai z: %d\n", nilx);
  }

  nilx = Stack::CountStack(); // Pemanggilan fungsi statik, untuk mendapatkan
                              // Nilai anggota data yang statik

  Lent = y.LenStack();
  printf("Panjang stack y : %d\n", Lent);
  for (i = 0; i <= 1; i++)
  {
    y >> (nilx);
    printf("Nilai y: %d\n", nilx);
  }

  nilx = Stack::CountStack(); // Pemanggilan fungsi statik, untuk mendapatkan
                              // Nilai anggota data yang statik

  printf("Jumlah Object Stack  yang diciptakan : %d\n", nilx); // (5)
  delete ptr;                                                  // Delete free store object
  return 0;
}
