<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    public function run(): void
    {
        $planos = [
            ['nome' => 'Mensal',     'duracao_meses' => 1,  'valor' => 109.90, 'descricao' => 'Acesso livre à musculação por 1 mês.'],
            ['nome' => 'Trimestral', 'duracao_meses' => 3,  'valor' => 299.90, 'descricao' => 'Acesso livre à musculação por 3 meses.'],
            ['nome' => 'Semestral',  'duracao_meses' => 6,  'valor' => 549.90, 'descricao' => 'Acesso livre à musculação por 6 meses.'],
            ['nome' => 'Anual',      'duracao_meses' => 12, 'valor' => 999.90, 'descricao' => 'Acesso livre à musculação por 12 meses.'],
        ];

        foreach ($planos as $plano) {
            Plano::firstOrCreate(
                ['nome' => $plano['nome']], // como procurar
                $plano,                     // o que gravar se não achar
            );
        }
    }
}
