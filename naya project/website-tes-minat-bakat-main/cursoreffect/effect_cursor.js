// Ambil elemen kursor dari HTML
const cursor = document.querySelector('.cursor');

// Tambahkan "pendengar" untuk setiap gerakan mouse
document.addEventListener('mousemove', (e) => {
    // Update posisi (style 'left' dan 'top') dari elemen .cursor
    // sesuai dengan posisi mouse (e.clientX dan e.clientY)
    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';
});
