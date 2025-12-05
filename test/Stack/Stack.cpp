// pendefinisian member function  Pop di luar
// class body
#include "Stack.h"
// Stack constructor
// Contructor dengan ukuran stack
int Stack::n_stack = 0;

Stack::Stack(): size(10) // initialitation list
{ /* parameter s = ukuran stack */
  data = new int[10]; /* alokasi array integer dengan index 0 .. s -1 */
  topStack = 0;
  n_stack++;
}

// Contructor dengan ukuran stack
Stack::Stack(int s) : size(s)  // Initialitation List
{ /* parameter s = ukuran stack */
  data = new int[s]; /* alokasi array integer dengan index 0 .. s -1 */
  topStack = 0;
  n_stack++;
//  size = s;
}

Stack::Stack (const Stack& s) : size(s.size), topStack(s.topStack)  // Initialitation List
{
 int i;
 data = new int[size];
 for (i=0;i<size;i++)
  { data[i] = s.data[i]; }
  n_stack++;
 }

 Stack& Stack::operator=(const Stack& s)
   /* assign stack "s" ke stack "*this"  */
 {
   int i;
   delete [] data;          // bebaskan memory yang digunakan sebelumnya
   size = s.size;
   data = new int [size];   // alokasi ulang
   topStack = s.topStack;
   for (i=0; i<topStack; i++)
     { data[i]=s.data[i]; }
   return *this;
 }

 Stack::~Stack()  // destructor
 {
   delete data;
   n_stack--;
}

void Stack::Pop(int& item) { // deklarasi prototipe
  if (isEmpty()) {
     printf("Kosong\n");
       }
  else {
     this->topStack--;
     item=this->data[this->topStack];
  }
}
void Stack::Push(int item) { // deklarasi prototipe
  if (isFull()) {
     printf("Penuh\n");
  } else {
    this->data[this->topStack]=item;
    this->topStack++;
  }
}