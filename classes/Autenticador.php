<?php

class Autenticador
{
    private $usuarios = [];
    private $usuarioLogado = null;

    private $tentativas = [];
    private $bloqueados = [];

    private $maxTentativas = 3;
    private $tempoBloqueio = 30; //  (30 segundos)

    // Cadastrar usuário
    public function cadastrarUsuario(Usuario $usuario)
    {
        $this->usuarios[] = $usuario;
    }

    // Login com controle de bloqueio temporário
    public function login($email, $senha)
    {
        // Verifica se está bloqueado
        if (isset($this->bloqueados[$email])) {

            $tempoBloqueado = time() - $this->bloqueados[$email];

            // Se tempo expirou → desbloqueia
            if ($tempoBloqueado >= $this->tempoBloqueio) {
                unset($this->bloqueados[$email]);
                $this->tentativas[$email] = 0;
            } else {
                $tempoRestante = $this->tempoBloqueio - $tempoBloqueado;
                return "Usuário bloqueado. Tente novamente em {$tempoRestante} segundos.";
            }
        }

        foreach ($this->usuarios as $usuario) {

            if ($usuario->getEmail() === $email) {

                // Senha correta
                if ($usuario->verificarSenha($senha)) {

                    $this->tentativas[$email] = 0;
                    $this->usuarioLogado = $usuario;

                    return "Login realizado com sucesso!";
                }

                // Senha incorreta
                if (!isset($this->tentativas[$email])) {
                    $this->tentativas[$email] = 0;
                }

                $this->tentativas[$email]++;

                // Bloqueia se atingir limite
                if ($this->tentativas[$email] >= $this->maxTentativas) {
                    $this->bloqueados[$email] = time();
                    return "Usuário bloqueado por 5 minutos devido a várias tentativas inválidas.";
                }

                return "Senha incorreta. Tentativa {$this->tentativas[$email]} de {$this->maxTentativas}.";
            }
        }

        return "Usuário não encontrado.";
    }

    // Logout
    public function logout()
    {
        $this->usuarioLogado = null;
    }

    // Sessão simulada
    public function getUsuarioLogado()
    {
        return $this->usuarioLogado;
    }
}