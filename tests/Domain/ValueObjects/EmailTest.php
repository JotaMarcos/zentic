<?php
// tests/Domain/ValueObjects/EmailTest.php

require_once __DIR__ . '/../../../src/Domain/ValueObjects/Email.php';

class EmailTest {
    public function testDeveCriarEmailValido() {
        $email = new Email('usuario@gmail.com');
        assert($email->getValue() === 'usuario@gmail.com', "Falha: E-mail deveria ser válido.");
        
        $email2 = new Email('usuario@outlook.com');
        assert($email2->getValue() === 'usuario@outlook.com', "Falha: E-mail deveria ser válido.");
    }

    public function testNaoDeveCriarEmailInvalido() {
        try {
            new Email('usuario@yahoo.com');
            echo "Falha: Deveria ter lançado exceção para domínio não permitido.\n";
        } catch (InvalidArgumentException $e) {
            assert(strpos($e->getMessage(), 'não permitido') !== false, "Falha na mensagem de erro.");
        }
    }
}
