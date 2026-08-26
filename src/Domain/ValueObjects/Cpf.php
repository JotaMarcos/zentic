<?php
// src/Domain/ValueObjects/Cpf.php

class Cpf {
    private string $value;

    public function __construct(string $cpf) {
        $cleanCpf = preg_replace('/[^0-9]/is', '', $cpf);

        if (strlen($cleanCpf) !== 11) {
            throw new InvalidArgumentException("CPF deve conter 11 dígitos.");
        }

        if (!$this->validarDigitos($cleanCpf)) {
            throw new InvalidArgumentException("CPF inválido.");
        }

        $this->value = $cleanCpf;
    }

    public function getValue(): string {
        return $this->value;
    }

    private function validarDigitos(string $cpf): bool {
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        return true; 
    }
}
