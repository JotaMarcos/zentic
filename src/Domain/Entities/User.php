<?php
// src/Domain/Entities/User.php

class User {
    private ?int $id;
    private Cpf $cpf;
    private Email $email;
    private ?string $twoFactorCode = null;
    private ?DateTime $twoFactorExpiresAt = null;

    public function __construct(Cpf $cpf, Email $email, ?int $id = null) {
        $this->cpf = $cpf;
        $this->email = $email;
        $this->id = $id;
    }

    public function generateTwoFactorCode(): string {
        $this->twoFactorCode = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->twoFactorExpiresAt = (new DateTime())->modify('+5 minutes'); 
        return $this->twoFactorCode;
    }

    public function validateTwoFactorCode(string $code): bool {
        if ($this->twoFactorCode !== $code) {
            return false;
        }
        if (new DateTime() > $this->twoFactorExpiresAt) {
            throw new Exception("Código expirado. Solicite um novo.");
        }
        
        $this->twoFactorCode = null;
        $this->twoFactorExpiresAt = null;
        
        return true;
    }

    public function getId(): ?int { return $this->id; }
    public function getCpf(): Cpf { return $this->cpf; }
    public function getEmail(): Email { return $this->email; }
    public function getTwoFactorExpiresAt(): ?DateTime { return $this->twoFactorExpiresAt; }
}
