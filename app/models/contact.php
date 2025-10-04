<?php
// Contact model — simple DB operations
require_once __DIR__ . '/../../config/bootstrap.php';

class Contact {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create($name, $email, $message) {
        $stmt = $this->pdo->prepare('INSERT INTO contacts (name,email,message,created_at) VALUES (:n,:e,:m,NOW())');
        return $stmt->execute([':n'=>$name,':e'=>$email,':m'=>$message]);
    }

    public function paginate($limit=25, $offset=0) {
        $stmt = $this->pdo->prepare('SELECT * FROM contacts ORDER BY created_at DESC LIMIT :l OFFSET :o');
        $stmt->bindValue(':l', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':o', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM contacts WHERE id = :id');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute([':id'=>$id]);
    }
}