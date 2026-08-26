<?php
// tests/Domain/ValueObjects/CpfTest.php

require_once __DIR__ . '/../../../src/Domain/ValueObjects/Cpf.php';

class CpfTest {
    public function testDeveCriarCpfValidoLimpo() {
        $cpf = new Cpf('123.456.789-00');
        assert($cpf->getValue() === '12345678900', "Falha: CPF deveria retornar apenas números.");
    }

    public function testNaoDeveCriarCpfComTamanhoInvalido() {
        try {
            new Cpf('123456789');
            echo "Falha: Deveria ter lançado exceção para CPF incompleto.\n";
        } catch (InvalidArgumentException $e) {
            assert(true);
        }
    }
}
