<?php
// src/Controllers/AuthController.php

class AuthController {
    private PDO $db;

    public function __construct() {
        $host = getenv('DB_HOST') ?: 'db';
        $db   = getenv('DB_NAME') ?: 'corp_db';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: 'senha_root';

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die(json_encode(["status" => "error", "message" => "Falha na conexão com o banco de dados."]));
        }
    }

    public function identify() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $identificador = $input['identificador'] ?? '';

        try {
            if (strpos($identificador, '@') !== false) {
                $emailVO = new Email($identificador);
                $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :id");
                $stmt->execute(['id' => $emailVO->getValue()]);
            } else {
                $cpfVO = new Cpf($identificador);
                $stmt = $this->db->prepare("SELECT * FROM users WHERE cpf = :id");
                $stmt->execute(['id' => $cpfVO->getValue()]);
            }

            $userData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$userData) {
                throw new Exception("Cadastro não encontrado. Realize seu registro fornecendo CPF e E-mail corporativo.");
            }

            $user = new User(new Cpf($userData['cpf']), new Email($userData['email']), $userData['id']);
            $code = $user->generateTwoFactorCode();
            
            $update = $this->db->prepare("UPDATE users SET two_factor_code = :code, two_factor_expires_at = :expires WHERE id = :id");
            $update->execute([
                'code' => $code,
                'expires' => $user->getTwoFactorExpiresAt()->format('Y-m-d H:i:s'),
                'id' => $user->getId()
            ]);

            error_log("EMAIL ENVIADO para {$user->getEmail()->getValue()}: Seu código 2FA é $code");

            echo json_encode(["status" => "success", "message" => "Código 2FA enviado para seu e-mail corporativo!"]);

        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function register() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $cpf = $input['cpf'] ?? '';
        $email = $input['email'] ?? '';

        try {
            $cpfVO = new Cpf($cpf);
            $emailVO = new Email($email);

            $stmt = $this->db->prepare('INSERT INTO users (cpf, email) VALUES (:cpf, :email)');
            $stmt->execute([
                'cpf' => $cpfVO->getValue(),
                'email' => $emailVO->getValue()
            ]);

            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'Cadastro realizado com sucesso. Você já pode acessar o sistema.'
            ]);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'CPF ou e-mail já cadastrado.']);
                return;
            }

            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Não foi possível concluir o cadastro.']);
        }
    }

    public function verify2FA() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $identificador = $input['identificador'] ?? '';
        $codigo = $input['codigo'] ?? '';

        try {
            $idLimpo = preg_replace('/[^0-9a-zA-Z@.-]/', '', $identificador);
            $stmt = $this->db->prepare("SELECT * FROM users WHERE cpf = :id OR email = :id");
            $stmt->execute(['id' => $idLimpo]);
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$userData || $userData['two_factor_code'] !== $codigo) {
                throw new Exception("Código inválido.");
            }

            $expiresAt = new DateTime($userData['two_factor_expires_at']);
            if (new DateTime() > $expiresAt) {
                throw new Exception("Este código expirou. Tente novamente.");
            }

            $update = $this->db->prepare("UPDATE users SET two_factor_code = NULL, two_factor_expires_at = NULL WHERE id = :id");
            $update->execute(['id' => $userData['id']]);

            session_start();
            $_SESSION['user_id'] = $userData['id'];

            echo json_encode(["status" => "success", "message" => "Acesso liberado."]);
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
