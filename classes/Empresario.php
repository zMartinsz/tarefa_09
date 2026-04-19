<?php

require_once 'Usuario.php';

class Empresario extends Usuario
{
    protected $nomeNegocio;

    // Construtor
    public function __construct($id, $nome, $email, $senha, $nomeNegocio)
    {
        parent::__construct($id, $nome, $email, $senha);
        $this->setNomeNegocio($nomeNegocio);
    }

    // Getter
    public function getNomeNegocio()
    {
        return $this->nomeNegocio;
    }

    // Setter
    public function setNomeNegocio($nomeNegocio)
    {
        if (strlen($nomeNegocio) < 2) {
            throw new Exception("Nome do negócio deve ter pelo menos 2 caracteres.");
        }
        $this->nomeNegocio = $nomeNegocio;
    }

    // Método específico
    public function exibirNegocio()
    {
        return "Negócio: " . $this->nomeNegocio;
    }

    // Sobrescrita (polimorfismo simples)
    public function exibirDados()
    {
        return parent::exibirDados() . " | " . $this->exibirNegocio();
    }
}