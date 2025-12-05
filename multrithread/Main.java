public class Main {
    public static void main(String[] args) {

        // Thread 1
        Thread t1 = new Thread(() -> {
            for (int i = 1; i <= 5; i++) {
                System.out.println("Thread 1: " + i);
            }
        });

        // Thread 2
        Thread t2 = new Thread(() -> {
            for (int i = 1; i <= 5; i++) {
                System.out.println("Thread 2: " + i);
            }
        });

        // Mulai menjalankan kedua thread
        t1.start();
        t2.start();
    }
}
