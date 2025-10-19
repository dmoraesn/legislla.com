<?php

namespace Database\Factories\Legislla;


use App\Models\Legislla\Materia;
use Illuminate\Database\Eloquent\Factories\Factory;

class MateriaFactory extends Factory
{
    protected $model = Materia::class;

    public function definition(): array
    {
        return [
            'numero' => $this->faker->unique()->numerify('IND-###/2025'),
            'ano' => 2025,
            'tipo' => $this->faker->randomElement(['Indicação', 'Ofício', 'Requerimento', 'Projeto de Lei']),
            'autor' => $this->faker->randomElement(['Vereador Silva', 'Vereadora Souza', 'Vereador Lima']),
            'categoria' => $this->faker->randomElement(['Saúde', 'Educação', 'Infraestrutura', 'Meio Ambiente']),
            'titulo' => $this->faker->sentence(4),
            'ementa' => $this->faker->sentence(8),
            'problema_identificado' => $this->faker->paragraph(),
            'solucao_sugerida' => $this->faker->paragraph(),
            'amparo_legal' => 'Lei Municipal nº ' . $this->faker->numberBetween(100, 300) . '/2020',
            'palavras_chave' => implode(',', $this->faker->words(3)),
            'distrito' => $this->faker->randomElement(['Centro', 'Benfica', 'Aldeota', 'Messejana']),
            'comunidade' => $this->faker->streetName(),
            'status' => $this->faker->randomElement(['Em Tramitação', 'Aprovado', 'Arquivado']),
            'texto_final' => $this->faker->paragraph(5),
            'anexos' => json_encode([]),
        ];
    }
}
