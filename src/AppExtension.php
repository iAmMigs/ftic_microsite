<?php
namespace App\Twig;

use App\Repository\ProgramsRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class AppExtension extends AbstractExtension implements GlobalsInterface
{
    private ProgramsRepository $programRepository;

    public function __construct(ProgramsRepository $programRepository)
    {
        $this->programRepository = $programRepository;
    }

    public function getGlobals(): array
    {
        return [
            // 'progs' => $this->programRepository->findAll(),
            'progs' => $this->programRepository->findActive(),
        ];
    }
}
