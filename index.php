<?php

// String (nome da empresa)
$nomeEmpresa = "Xpto Ltda";

// String (cidade)
$cidade = "São Paulo";

// Inteiro (número de funcionários)
$numeroFuncionarios = 45;

// Float (faturamento mensal)
$faturamentoMensal = 125000.75;

// Booleana (empresa está ativa?)
$empresaAtiva = true;


echo "<h1>Dados da Empresa</h1>";

echo "<strong>Nome da Empresa:</strong> $nomeEmpresa<br>";
echo "<strong>Cidade:</strong> $cidade<br>";
echo "<strong>Número de Funcionários:</strong> $numeroFuncionarios<br>";
echo "<strong>Faturamento Mensal:</strong> R$ $faturamentoMensal<br>";

echo "<strong>Status:</strong> ";
if ($empresaAtiva) {
    echo "Ativa";
} else {
    echo "Inativa";
}
?>