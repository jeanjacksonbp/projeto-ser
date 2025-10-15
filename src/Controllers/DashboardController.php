<?php
namespace App\Controllers;

use PDO;
use App\Core\View;
use App\Models\Empresa;
use App\Models\Usuario;

class DashboardController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        // Verificar se usuário está logado
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?url=login');
            exit;
        }

        // Carregar dados para o dashboard
        $empresas = [];
        $totalEmpresas = 0;
        $totalUsuariosAtivos = 0;

        try {
            // Usar método estático ou instância
            $empresas = Empresa::all($this->pdo);
            $totalEmpresas = count($empresas);

            // Para usuários ativos, usar modelo Usuario
            $usuarioModel = new Usuario($this->pdo);
            $totalUsuariosAtivos = $usuarioModel->contarAtivos();

        } catch (\Throwable $e) {
            // Log do erro e continua com valores padrão
            error_log('Erro no dashboard: ' . $e->getMessage());
        }

        // Carregar view com dados
        $data = compact('empresas', 'totalEmpresas', 'totalUsuariosAtivos');
        
        // Se View::make não existir, usar include tradicional
        if (method_exists(View::class, 'make')) {
            View::make('dashboard', $data);
        } else {
            // Extrair variáveis para uso na view
            extract($data);
            include __DIR__ . '/../../resources/views/dashboard.php';
        }
    }
}
