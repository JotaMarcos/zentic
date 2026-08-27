<?php
// src/Domain/ValueObjects/Email.php

class Email {
    private string $value;
    private array $allowedDomains = ['gmail.com', 'outlook.com', 'hotmail.com', 'tjam.jus.br', 'am.senac.br'];

    public function __construct(string $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Formato de e-mail inválido.");
        }

        $domain = substr(strrchr($email, "@"), 1);
        if (!in_array($domain, $this->allowedDomains)) {
            throw new InvalidArgumentException("Domínio de e-mail não permitido. Use Gmail, Outlook ou Hotmail.");
        }

        $this->value = $email;
    }

    public function getValue(): string {
        return $this->value;
    }
}
