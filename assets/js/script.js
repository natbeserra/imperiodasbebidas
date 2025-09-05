function sendWhats(event) {
    event.preventDefault(); // Corrigido o erro de digitação

    const name = document.getElementById('name').value; // Pegando o valor digitado
    const message = document.getElementById('message').value; // Pegando o valor digitado
    const fone = '55549000000';

    const text = `Olá! Me chamo ${name}, ${message}`;
    const msgFormat = encodeURIComponent(text);

    const url = `https://wa.me/${fone}/?text=${msgFormat}`;

    window.open(url, '_blank');
}
