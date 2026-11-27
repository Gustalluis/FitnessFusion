<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Funcionario;
use App\Models\Inscricao;
use App\Models\Plano;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Segunda trava: mesmo chamado direto com --class, não roda fora do local
        if (! app()->environment('local')) {
            $this->command->warn('DemoSeeder ignorado: só roda em ambiente local.');

            return;
        }

        $planos = Plano::where('ativo', true)->get();

        if ($planos->isEmpty()) {
            throw new RuntimeException('Rode o PlanoSeeder antes do DemoSeeder.');
        }

        // Equipe
        Funcionario::factory(5)->create();

        // 20 alunos: cada um com 0 a 2 matrículas vencidas e 1 ativa
        Cliente::factory(20)->create()->each(function (Cliente $cliente) use ($planos) {
            Inscricao::factory(random_int(0, 2))->vencida()->for($cliente)->recycle($planos)->create();
            Inscricao::factory()->for($cliente)->recycle($planos)->create();
        });

        // 3 alunos que cancelaram
        Cliente::factory(3)->create()->each(function (Cliente $cliente) use ($planos) {
            Inscricao::factory()->cancelada()->for($cliente)->recycle($planos)->create();
        });

        // Decisão 6: funcionário que também é aluno, com a mesma conta
        $funcionario = Funcionario::factory()->create();
        $clienteFuncionario = Cliente::factory()->for($funcionario->user)->create();
        Inscricao::factory()->for($clienteFuncionario)->recycle($planos)->create();

        // Decisão 8: titular anonimizado que mantém o histórico financeiro
        $anonimo = Cliente::factory()->for(User::factory()->anonimizado())->create();
        Inscricao::factory()->vencida()->for($anonimo)->recycle($planos)->create();
    }
}
