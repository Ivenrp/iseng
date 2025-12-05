#ifndef STACK_H
#define STACK_H
#include <stdio.h>
class Stack
{

public:
  Stack();
  Stack(int);
  Stack(const Stack &);
  Stack &operator=(const Stack &);
  ~Stack();
  // fungsi anggota
  void Pop(int &);       // deklarasi prototipe Push
  void Push(int);        // deklarasi prototipe Pop
  void operator<<(int x) // Push
  {
    Push(x);
  }
  void operator>>(int &item) // Pop
  {
    Pop(item);
  }
  int LenStack()
  {
    return topStack;
  }
  static int CountStack()
  {
    return n_stack;
  }

private:
  // data member
  //  const int defaultStackSize = 500;

  static int n_stack; // jumlah object stack yang telah diciptakan

protected:
  int topStack; // posisi yang akan diisi berikutnya
  int size;     // daya tampung stack
  int kuring;
  int *data;
  /* pendefinisan di dalam kelas body */
  int isEmpty() const
  {
    return topStack == 0;
  }

  int isFull()
  {
    return size == topStack;
  }
};
#endif