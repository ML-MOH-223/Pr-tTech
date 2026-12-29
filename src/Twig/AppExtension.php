<?php

namespace App\Twig;

use App\Repository\EmpruntRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class AppExtension extends AbstractExtension
{
    public function __construct(
        private readonly EmpruntRepository $empruntRepository,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('prettech_nav_counts', $this->getNavCounts(...)),
        ];
    }

    /**
     * @return array{emprunts: int, retards: int}
     */
    public function getNavCounts(): array
    {
        return [
            'emprunts' => $this->empruntRepository->count(['dateRetour' => null]),
            'retards' => \count($this->empruntRepository->findRetards()),
        ];
    }
}
