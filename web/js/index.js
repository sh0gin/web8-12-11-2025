let input = document.getElementById('user-password');
let newdiv = document.createElement('div');
newdiv.classList.add('danger')
input.parentElement.appendChild(newdiv);


input.addEventListener('input', function (elem) {
    input.classList.remove('border-warning', 'border-success', 'border-danger');
    if (/(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!#$%])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none')
        newdiv.textContent = 'Надежный пароль';
    } else if (/(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none')
        newdiv.textContent = 'Хороший пароль, чтобы улучшить добавите специальный символы(!#$%)';
    } else if (/(?=.*[A-Z])(?=.*[a-z])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none')
        newdiv.textContent = 'Средний пароль, чтобы улучшить добавите цифры и специальный символы(!#$%)';
    } else if (input.value.length >= 6) {
        newdiv.classList.remove('d-none')
        newdiv.textContent = 'Слабый пароль пароль, чтобы улучшить добавите латиницу двух регистров, цифры и специальный символы(!#$%)';
    } else {
        newdiv.classList.add('d-none')
    }
})