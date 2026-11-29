<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Throwable;

class AtualizarDominiosBloqueados extends Command
{
    protected $signature = 'email:atualizar-dominios-bloqueados';

    protected $description = 'Atualizar a lista de domínios de e-mails temporários';

    private const FONTES = [
        'https://raw.githubusercontent.com/disposable-email-domains/disposable-email-domains/main/disposable_email_blocklist.conf',
        'https://disposable.github.io/disposable-email-domains/domains.txt',
    ];

    public function handle(): int
    {
        $dominios = [];

        try {

            foreach (self::FONTES as $fonte) {

                $this->info('Baixando: ' . $fonte);

                $response = Http::timeout(60)
                    ->retry(3, 1000)
                    ->get($fonte)
                    ->throw();

                $lista = $this->normalizarDominios(
                    $response->body()
                );

                if (count($lista) < 1000) {
                    throw new \RuntimeException(
                        'Lista inválida ou incompleta: ' . $fonte
                    );
                }

                $this->info(
                    'Domínios encontrados: ' . count($lista)
                );

                $dominios = array_merge($dominios, $lista);
            }

            $dominios = array_unique($dominios);

            sort($dominios);

            $arquivo = resource_path(
                'data/disposable_email_blocklist.conf'
            );

            File::ensureDirectoryExists(dirname($arquivo));

            File::replace(
                $arquivo,
                implode(PHP_EOL, $dominios) . PHP_EOL,
                0644
            );

            $this->info('Lista atualizada com sucesso!');
            $this->info('Total de domínios: ' . count($dominios));
            $this->info('Atualização: ' . now()->format('d/m/Y H:i:s'));

            return self::SUCCESS;
        } catch (Throwable $exception) {

            $this->error('Falha ao atualizar a lista de domínios.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function normalizarDominios(string $conteudo): array
    {
        $dominios = preg_split('/\R/', $conteudo);

        $dominios = array_map(
            fn($dominio) => strtolower(trim($dominio)),
            $dominios
        );

        return array_values(array_unique(array_filter(
            $dominios,
            fn($dominio) =>
            str_contains($dominio, '.') &&
                filter_var(
                    $dominio,
                    FILTER_VALIDATE_DOMAIN,
                    FILTER_FLAG_HOSTNAME
                ) !== false
        )));
    }
}
