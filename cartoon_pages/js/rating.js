// // To access the stars
// let stars = 
//     document.getElementsByClassName("star");
// let output = 
//     document.getElementById("output");

// // Funtion to update rating
// function gfg(n) {
//     remove();
//     for (let i = 0; i < n; i++) {
//         if (n == 1) cls = "one";
//         else if (n == 2) cls = "two";
//         else if (n == 3) cls = "three";
//         else if (n == 4) cls = "four";
//         else if (n == 5) cls = "five";
//         stars[i].className = "star " + cls;
//     }
//     output.innerText = "Rating is: " + n + "/5";
// }
// // To remove the pre-applied styling
// function remove() {
//     let i = 0;
//     while (i < 5) {
//         stars[i].className = "star";
//         i++;
//     }
// }

const box = document.getElementById('rating-box');
const cookieName = 'rating_' + box.dataset.id;

function setCookie(name, value, days = 365){
    const expires = new Date(Date.now() + days * 864e5).toUTCString();
    document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires}; path=/; SameSite=Lax`;

}

function getCookie(name){
    const match  = document.cookie.split('; ').find(c => c.startsWith(name + '='));
    return match ? decodeURIComponent(match.split('=')[1]) : null;
}

function showRating(n){
    box.querySelectorAll('.star').forEach((star, i) => {
        star.style.color = i < n ? 'gold' : '';
    });
    document.getElementById('output').textContent = 'Rating is: ' + n + '/5';
}

function gfg(n){
    showRating(n);
    setCookie(cookieName, n);
}

const saved = parseInt(getCookie(cookieName), 10);
if (saved >= 1 && saved <= 5){
    showRating(saved);
}
