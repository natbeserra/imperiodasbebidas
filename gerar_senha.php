<?php
$senha_pura = '230509'; // Troque por uma senha forte e segura
$senha_criptografada = password_hash($senha_pura, PASSWORD_DEFAULT);

echo "A senha criptografada para o seu banco de dados é: <br>";
echo "<strong>" . $senha_criptografada . "</strong>";
?>