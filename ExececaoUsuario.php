<?php
require_once 'Usuario.php';

echo "<h3>Sistema de Cadastro de Usuários com Tratamento de Exceções</h3>";

// --- Teste 1: Dados Válidos ---
echo "<b>Teste 1: Criando usuário com dados válidos...</b><br>";
try {
    $usuario1 = new Usuario("Joao da Silva", "joao.silva@example.com");
    echo "Usuário criado com sucesso! -> " . $usuario1->getDados() . "<br>";
} catch (Exception $e) {
    echo "Erro capturado: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// --- Teste 2: Nome Inválido ---
echo "<b>Teste 2: Criando usuário com nome inválido (contém números)...</b><br>";
try {
    $usuario2 = new Usuario("Ana Souza 123", "ana.souza@example.com");
    echo "Usuário criado com sucesso! -> " . $usuario2->getDados() . "<br>";
} catch (Exception $e) {
    echo "Erro capturado: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// --- Teste 3: E-mail Inválido ---
echo "<b>Teste 3: Criando usuário com e-mail inválido...</b><br>";
try {
    $usuario3 = new Usuario("Carlos Pereira", "carlos.pereira@dominio");
    echo "Usuário criado com sucesso! -> " . $usuario3->getDados() . "<br>";
} catch (Exception $e) {
    echo "Erro capturado: " . $e->getMessage() . "<br>";
}
?>
