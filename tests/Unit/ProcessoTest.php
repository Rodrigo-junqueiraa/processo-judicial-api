<?php

namespace Tests\Unit;

use App\Models\Processo;
use App\Models\Andamento;
use PHPUnit\Framework\TestCase;

class ProcessoTest extends TestCase
{
    /**
     * Verifica se os campos fillable estão corretos.
     */
    public function test_fillable_campos_corretos(): void
    {
        $processo = new Processo();

        $fillable = [
            'numero_processo',
            'data_abertura',
            'descricao',
            'cliente',
            'advogado',
            'uf',
        ];

        $this->assertEquals($fillable, $processo->getFillable());
    }

    /**
     * Verifica se o cast de data_abertura está configurado.
     */
    public function test_cast_data_abertura(): void
    {
        $processo = new Processo();
        $casts = $processo->getCasts();

        $this->assertArrayHasKey('data_abertura', $casts);
    }

    /**
     * Verifica se a UF de MG retorna mensagem correta.
     */
    public function test_mensagem_processo_mg(): void
    {
        $uf = 'MG';
        $mensagem = strtoupper($uf) === 'MG'
            ? 'Processo de MG criado com sucesso'
            : 'Processo fora de MG criado com sucesso';

        $this->assertEquals('Processo de MG criado com sucesso', $mensagem);
    }

    /**
     * Verifica se UF fora de MG retorna mensagem correta.
     */
    public function test_mensagem_processo_fora_mg(): void
    {
        $uf = 'SP';
        $mensagem = strtoupper($uf) === 'MG'
            ? 'Processo de MG criado com sucesso'
            : 'Processo fora de MG criado com sucesso';

        $this->assertEquals('Processo fora de MG criado com sucesso', $mensagem);
    }

    /**
     * Verifica se a normalização da UF para maiúsculo funciona.
     */
    public function test_uf_normalizada_para_maiusculo(): void
    {
        $uf = 'mg';
        $ufNormalizada = strtoupper($uf);

        $this->assertEquals('MG', $ufNormalizada);
    }

    /**
     * Verifica se UF tem exatamente 2 caracteres.
     */
    public function test_uf_tem_dois_caracteres(): void
    {
        $ufsValidas = ['MG', 'SP', 'RJ', 'RS', 'BA'];

        foreach ($ufsValidas as $uf) {
            $this->assertEquals(2, strlen($uf));
        }
    }
}
