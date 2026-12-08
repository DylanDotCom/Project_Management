

let btn = document.getElementById("backToTop");

window.onscroll = function () {
  if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
    btn.style.display = "block";
  } else {
    btn.style.display = "none";
  }
};

function topFunction() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.addEventListener('submit', async (e) => {
  const form = e.target;
  if (!form.closest('.comments')) return;   // only the comment form
  e.preventDefault();

  const button = form.querySelector('button[type="submit"]');
  button.disabled = true;

  try {
    // post the comment; fetch follows the redirect and returns the article page
    const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
    const html = await res.text();

    // take the updated comments section from that page
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const fresh = doc.getElementById('comments');

    if (fresh) {
      document.getElementById('comments').innerHTML = fresh.innerHTML;
    } else {
      alert('Could not post the comment.');
      button.disabled = false;
    }
  } catch (err) {
    alert('Something went wrong. Please try again.');
    button.disabled = false;
  }
});
