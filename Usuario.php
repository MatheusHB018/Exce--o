<?php

class Usuario
{
    public $nome;
    public $email;

    public function __construct($nome, $email)
    {
        // Chama os métodos de validação. Se algum falhar, uma exceção será lançada
        // e a execução do construtor será interrompida.
        $this->validarNome($nome);
        $this->validarEmail($email);

        // Se as validações passarem, atribui os valores aos atributos.
        $this->nome = $nome;
        $this->email = $email;
    }

    /**
     * Valida o nome do usuário.
     * Deve conter apenas letras e espaços.
     */
    private function validarNome($nome)
    {
        // Use o método preg_match() para apenas aceitar letras no nome [cite: 1516]
        if (!preg_match("/^[a-zA-Z\s]+$/", $nome)) {
            // Lança uma exceção se o nome for inválido [cite: 1518]
            throw new Exception("Nome inválido. O nome deve conter apenas letras e espaços.");
        }
    }

    /**
     * Valida o e-mail do usuário.
     * Deve ter um formato de e-mail válido.
     */
    private function validarEmail($email)
    {
        // Use a função filter_var() para validar caracteres aceitáveis para e-mail [cite: 1517]
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Lança uma exceção se o e-mail for inválido
            throw new Exception("Email inválido. O formato do e-mail fornecido não é válido.");
        }
    }

    public function getDados()
    {
        return "Nome: " . $this->nome . ", Email: " . $this->email;
    }
}
?>