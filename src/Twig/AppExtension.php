<?php
// Fichier appartenant au tp précédent
namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('initiales', [$this, 'initiales']),
            // Le filtre renvoie un lien HTML ; la méthode échappe elle-même ses données.
            new TwigFilter('tel', [$this, 'telephone'], ['is_safe' => ['html']]),
        ];
    }

    public function initiales(array $personne): string
    {
        $prenom = trim((string) ($personne['prenom'] ?? ''));
        $nom = trim((string) ($personne['nom'] ?? ''));
        $initiales = [];
        if ($prenom !== '') {
            $initiales[] = mb_strtoupper(mb_substr($prenom, 0, 1, 'UTF-8'), 'UTF-8') . '.';
        }
        if ($nom !== '') {
            $initiales[] = mb_strtoupper(mb_substr($nom, 0, 1, 'UTF-8'), 'UTF-8') . '.';
        }

        return implode(' ', $initiales);
    }

    public function telephone(string $numero): string
    {
        $numero = trim($numero);
        if ($numero === '') {
            return '—';
        }
        $href = preg_replace('/[^0-9+]/u', '', $numero) ?? '';
        $hrefEchappe = htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $numeroEchappe = htmlspecialchars($numero, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return sprintf('<a href="tel:%s">%s</a>', $hrefEchappe, $numeroEchappe);
    }
}
