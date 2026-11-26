<?php
require '../config/database.php';

$id = (int)($_POST['id'] ?? 0);

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$responsavel = trim($_POST['responsavel'] ?? '');
$categoria = $_POST['categoria'] ?? 'Geral';
$prazo = $_POST['prazo'] ?? date('Y-m-d');
$prioridade = $_POST['prioridade'] ?? 'Média';
$status = $_POST['status'] ?? 'Pendente';


if ($titulo === '' || $responsavel === '' || $prazo === '') {
    header('Location: form.php' . ($id ? "?id=$id&erro=1" : "?erro=1"));
    exit;
}

if ($id > 0) {
    $q = $pdo->prepare(
        'UPDATE tarefas SET titulo=?, descricao=?, responsavel=?, categoria=?, prazo=?, prioridade=?, status=? WHERE id=?'
    );

    $q->execute([
        $titulo,
        $descricao,
        $responsavel,
        $categoria,
        $prazo,
        $prioridade,
        $status,
        $id
    ]);

    header('Location: index.php');
    exit;
}


$q = $pdo->prepare(
    'INSERT INTO tarefas (titulo, descricao, responsavel, categoria, prazo, prioridade, status)
    VALUES (?, ?, ?, ?, ?, ?, ?)'
);

$q->execute([
    $titulo,
    $descricao,
    $responsavel,
    $categoria,
    $prazo,
    $prioridade,
    $status
]);

header('Location: index.php');
exit;
