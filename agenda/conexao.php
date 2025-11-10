<?php
$servidor = "localhost";
$usuario = "";
$senha = "";
$banco = "banco";

// Criar conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// Verificar conexão
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
} else {
    echo "Conectado com sucesso!";
}

// Definir charset (evita problemas com acentuação)
mysqli_set_charset($conexao, "utf8mb4");
?>
