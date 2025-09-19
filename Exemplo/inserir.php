<meta charset="UTF-8">

<form name="dadosCliente" action="conexao.php" method="post">
    <table border="1">
        <tbody>
        <tr>
            <td>Nome</td>
            <td> <input type="text" name="nome" value=""></td>
        </tr>
        <tr>
            <td>Nascimento</td>
            <td> <input type="date" name="nascimento" value=""></td>
        </tr>
        <tr>
            <td>Endereço</td>
            <td> <input type="text" name="endereco" value=""></td>
        </tr>
        <tr>
            <td>Bairro</td>
            <td> <input type="text" name="bairro" value=""></td>
        </tr>
        <tr>
            <td> <button type="hidden" name="acao" value="inserir"></button></td>
            <td> <button type="submit" name="Enviar" value="enviar"></button></td>
        </tr>
        </tbody>
    </table>


</form>




</form>