<?php

namespace Tests\Unit;

use App\Models\Andamento;
use PHPUnit\Framework\TestCase;

class AndamentoTest extends TestCase
{
    /**
     * Verifica se os campos fillable estão corretos.
     */
    public function test_fillable_campos_corretos(): void
    {
        $andamento = new Andamento();

        $fillable = [
            'processo_id',
            'data',
            'descricao',
        ];

        $this->assertEquals($fillable, $andamento->getFillable());
    }

    /**
     * Verifica se o cast de data está configurado.
     */
    public function test_cast_data(): void
    {
        $andamento = new Andamento();
        $casts = $andamento->getCasts();

        $this->assertArrayHasKey('data', $casts);
    }

    /**
     * Verifica se processo_id está nos fillable (vínculo obrigatório).
     */
    public function test_processo_id_esta_no_fillable(): void
    {
        $andamento = new Andamento();

        $this->assertContains('processo_id', $andamento->getFillable());
    }

    /**
     * Verifica se descricao está nos fillable.
     */
    public function test_descricao_esta_no_fillable(): void
    {
        $andamento = new Andamento();

        $this->assertContains('descricao', $andamento->getFillable());
    }

    /**
     * Verifica se data está nos fillable.
     */
    public function test_data_esta_no_fillable(): void
    {
        $andamento = new Andamento();

        $this->assertContains('data', $andamento->getFillable());
    }
}
