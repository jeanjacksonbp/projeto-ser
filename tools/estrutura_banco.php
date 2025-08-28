<?php
// Script: estrutura_banco.php
// Gera relatório da estrutura do banco de dados MySQL (tabelas, campos e FKs)
// Autor: Jackson Ballock

require_once __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>📊 Estrutura das Tabelas do Banco: <code>" . DB_NAME . "</code></h2>";

    // 1. Estrutura de colunas
    $stmt = $pdo->prepare("
        SELECT 
            TABLE_NAME AS tabela,
            COLUMN_NAME AS campo,
            COLUMN_TYPE AS tipo,
            IS_NULLABLE AS pode_null,
            COLUMN_KEY AS chave,
            COLUMN_DEFAULT AS padrao,
            EXTRA AS extra
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = :dbname
        ORDER BY TABLE_NAME, ORDINAL_POSITION
    ");
    $stmt->execute([':dbname' => DB_NAME]);
    $campos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>📋 Colunas:</h3>";
    if (count($campos) === 0) {
        echo "<p><strong>Nenhuma coluna encontrada. Verifique o nome do banco em config.php.</strong></p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0'><tr>
            <th>Tabela</th><th>Campo</th><th>Tipo</th><th>NULL</th><th>Chave</th><th>Padrão</th><th>Extra</th>
        </tr>";
        foreach ($campos as $row) {
            echo "<tr>
                <td>{$row['tabela']}</td>
                <td>{$row['campo']}</td>
                <td>{$row['tipo']}</td>
                <td>{$row['pode_null']}</td>
                <td>{$row['chave']}</td>
                <td>{$row['padrao']}</td>
                <td>{$row['extra']}</td>
            </tr>";
        }
        echo "</table>";
    }

    // 2. Chaves estrangeiras
    $stmt2 = $pdo->prepare("
        SELECT 
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = :dbname
          AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    $stmt2->execute([':dbname' => DB_NAME]);
    $fks = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>🔗 Relacionamentos (Chaves Estrangeiras):</h3>";
    if (count($fks) === 0) {
        echo "<p><em>Nenhum relacionamento encontrado.</em></p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0'><tr>
            <th>Tabela</th><th>Campo</th><th>Relaciona com</th><th>Campo Referenciado</th><th>Restrição</th>
        </tr>";
        foreach ($fks as $fk) {
            echo "<tr>
                <td>{$fk['TABLE_NAME']}</td>
                <td>{$fk['COLUMN_NAME']}</td>
                <td>{$fk['REFERENCED_TABLE_NAME']}</td>
                <td>{$fk['REFERENCED_COLUMN_NAME']}</td>
                <td>{$fk['CONSTRAINT_NAME']}</td>
            </tr>";
        }
        echo "</table>";
    }

    // 1. Cria diretório docs se não existir
    $docsDir = __DIR__ . '/../docs';
    if (!is_dir($docsDir)) {
        mkdir($docsDir, 0777, true);
    }

    // 2. Botão para gerar documentação Markdown
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gerar_md'])) {
        ob_start();
        echo "# Estrutura das Tabelas do Banco: `" . DB_NAME . "`\n\n";

        // Colunas
        echo "## Colunas\n\n";
        if (count($campos) === 0) {
            echo "**Nenhuma coluna encontrada.**\n\n";
        } else {
            $tabelaAtual = '';
            foreach ($campos as $row) {
                if ($row['tabela'] !== $tabelaAtual) {
                    if ($tabelaAtual !== '') echo "\n";
                    $tabelaAtual = $row['tabela'];
                    echo "### Tabela: `{$tabelaAtual}`\n";
                    echo "| Campo | Tipo | NULL | Chave | Padrão | Extra |\n";
                    echo "|-------|------|------|-------|--------|-------|\n";
                }
                echo "| {$row['campo']} | {$row['tipo']} | {$row['pode_null']} | {$row['chave']} | {$row['padrao']} | {$row['extra']} |\n";
            }
            echo "\n";
        }

        // FKs
        echo "## Relacionamentos (Chaves Estrangeiras)\n\n";
        if (count($fks) === 0) {
            echo "_Nenhum relacionamento encontrado._\n";
        } else {
            echo "| Tabela | Campo | Relaciona com | Campo Referenciado | Restrição |\n";
            echo "|--------|-------|---------------|--------------------|-----------|\n";
            foreach ($fks as $fk) {
                echo "| {$fk['TABLE_NAME']} | {$fk['COLUMN_NAME']} | {$fk['REFERENCED_TABLE_NAME']} | {$fk['REFERENCED_COLUMN_NAME']} | {$fk['CONSTRAINT_NAME']} |\n";
            }
            echo "\n";
        }

        $md = ob_get_clean();
        file_put_contents($docsDir . '/estrutura_banco.md', $md);
        echo "<p style='color:green'><strong>Arquivo <code>docs/estrutura_banco.md</code> gerado com sucesso!</strong></p>";
    }

    // 3. Formulário do botão
    echo '<form method="post" style="margin-bottom:20px;">
        <button type="submit" name="gerar_md">📄 Gerar documentação Markdown</button>
    </form>';

} catch (PDOException $e) {
    echo "<p style='color:red'><strong>Erro de conexão:</strong> " . $e->getMessage() . "</p>";
}
?>
