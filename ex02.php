<!-- Uma empresa de tecnologia está desenvolvendo um sistema para tratamento de
textos.
Crie uma função chamada inverterTexto() que receba uma string e retorne o texto
completamente invertido.
Além disso, exiba a quantidade de caracteres existentes na string original. -->

<?php

function inverterTexto($texto){
     $textoInvertido = strrev($texto);
     $quantidadeCaracteres = strlen ($texto);

     return textoInvertido;
     return quantidadeCaracteres;

}

$texto = "teste 123";

echo "o texto original: $texto<br> ";

echo "texto invertido:" . inverterTexto($texto);
echo "quantidade caracteres: $quantidadeCaracteres";








?>