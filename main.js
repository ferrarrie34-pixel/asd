const burger = document.querySelector('#burger');
const nav = document.querySelector('#nav');

if (burger) {
    burger.addEventListener('click', () => {
        nav.classList.toggle('open');
    });
}

const slides = [...document.querySelectorAll('.slide')];
let current = 0;

function showSlide(index) {
    if (!slides.length) {
        return;
    }

    slides[current].classList.remove('active');
    current = (index + slides.length) % slides.length;
    slides[current].classList.add('active');
}

document.querySelectorAll('.slide-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const direction = btn.dataset.dir === 'next' ? 1 : -1;
        showSlide(current + direction);
    });
});

if (slides.length) {
    setInterval(() => {
        showSlide(current + 1);
    }, 4500);
}

const reg = document.querySelector('#registerForm');

if (reg) {
    reg.addEventListener('submit', (event) => {
        const login = reg.login.value.trim();
        const phone = reg.phone.value.trim();

        if (!/^[A-Za-z0-9]{6,}$/.test(login)) {
            alert('Логин должен содержать латиницу и цифры, минимум 6 символов.');
            event.preventDefault();
        }

        if (!/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(phone)) {
            alert('Телефон должен быть в формате 8(XXX)XXX-XX-XX.');
            event.preventDefault();
        }
    });
}
