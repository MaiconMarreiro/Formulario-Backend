<?php
    if(isset($_POST["acao"])){
        if($_POST["acao"] == "inserir"){
            inserirDados();
        }
    }

    function abrirBanco (){
        $conexao = new mysqli("localhost","root","","consumo_energia");
        return $conexao;
    }

    function inserirDados(){
        $banco = abrirBanco();
        $sql = "INSERT INTO cliente(nome, sexo, endereco, cep, bairro, cpf, nascimento, data_vencimento, unidade_consumidora, kwh, valor_total) "
        . "VALUES ('{$_POST["nome"]}', '{$_POST["sexo"]}', '{$_POST["endereco"]}', '{$_POST["cep"]}', '{$_POST["bairro"]}', '{$_POST["cpf"]}', '{$_POST["nascimento"]}', '{$_POST["data_vencimento"]}', '{$_POST["unidade_consumidora"]}', '{$_POST["kwh"]}', '{$_POST["valor_total"]}')";
         $banco->query($sql);
         $banco->close();
         voltarIndex();
    }

    function voltarIndex(){
        header("location:consumo.html");
    }
?>