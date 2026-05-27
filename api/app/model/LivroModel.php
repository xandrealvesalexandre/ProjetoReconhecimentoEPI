<?php

class LivroModel{
    private $db;
    public function __construct($db) {
        $this->db = $db;
        }
        public function buscarLivros() {
            $stmt =$this->db->query('SELECT l.id_livros, l.titulo, l.descricao, l.autor, e.quantidade_atual AS estoque FROM livros l INNER JOIN estoque e ON l.id_livros = e.id_livros;');
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    
    public function getLivrosTituloPeloTitulo($titulo) {
        $stmt = $this->db->prepare('SELECT l.id_livros, l.titulo, l.descricao, l.autor, e.quantidade_atual AS estoque 
                                    FROM livros l 
                                    INNER JOIN estoque e ON e.id_livros = l.id_livros 
                                    WHERE l.titulo LIKE :titulo');
        
        $stmt->bindValue(':titulo', '%' . $titulo . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
}

?>