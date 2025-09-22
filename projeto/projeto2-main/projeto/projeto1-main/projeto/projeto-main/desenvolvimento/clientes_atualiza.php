<?php
include 'conecta.php';
$id = $_GET['id'];
$nome = $_POST['nome'];
$celular = $_POST['celular'];
$endereço = $_POST['endereço'];
$número = $_POST['número'];
$complemento = $_POST['complemento'];
$cidade = $_POST['cidade'];
$cpf = $_POST['cpf'];
$sql = "UPDATE clientes SET nome=?,celular=?,endereco=?,numero=?,complemento=?,cidade=?,cpf=? WHERE id=?";
$stmt = $conn->prepare($sql) or die($conn->$error);
if (!$stmt) {
    echo "Erro de atualização".$conn->error;
}
$stmt->bind_param('sssisssi', $nome,$celular,$endereço,$número,$complemento,$cidade,$cpf,$id);
$stmt->execute();
$conn->close();
echo "<script language='javascript' type='text/javascript'>
window.location.href='clientes.php'
</script>";
?>