<?php

class Usuario
{
    // Encapsulamento
    protected $id;
    protected $nome;
    protected $email;
    protected $senha;
    // Construtor
    public function __construct($id, $nome, $email, $senha)
    {
        $this->setId($id);
        $this->setNome($nome);
        $this->setEmail($email);
        $this->setSenha($senha);
    }

    // GETTERS E SETTERS

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        if (strlen($nome) < 3) {
            throw new Exception("Nome deve ter pelo menos 3 caracteres.");
        }
        $this->nome = $nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido.");
        }
        $this->email = $email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        // Segurança: hash da senha
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
    }

    // Método para verificar senha
    public function verificarSenha($senhaDigitada)
    {
        return password_verify($senhaDigitada, $this->senha);
    }

    // Exibir dados (sem mostrar senha!)
    public function exibirDados()
    {
        return "ID: {$this->id} | Nome: {$this->nome} | Email: {$this->email}";
    }
}