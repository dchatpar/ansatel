
document.addEventListener('DOMContentLoaded', function() {
    const letters = document.querySelectorAll('.letter');

    letters.forEach((letter, index) => {
        setTimeout(() => {
            letter.classList.add('appear');
        }, index * 200); // Delay each letter's appearance
    });

    setTimeout(() => {
        window.location.href = 'index.html'; // Replace with your actual next page URL
    }, letters.length * 200 + 1000); // Redirect after letters appear (adjust delay if needed)
});
