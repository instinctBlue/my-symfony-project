<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LuckyController extends AbstractController
{
    // Page showing a random number; accepts /lucky or /lucky/50 or ?max=20
    #[Route('/lucky/{max}', name: 'lucky_number', defaults: ['max' => 100], requirements: ['max' => '\d+'])]
    public function number(Request $request, int $max = 100): Response
    {
        // allow ?max=... to override
        $max = max(1, $request->query->getInt('max', $max));
        $number = random_int(1, $max);

        return $this->render('lucky/number.html.twig', [
            'number' => $number,
            'max' => $max,
        ]);
    }

    // Simple JSON API: /api/lucky?max=50
    #[Route('/api/lucky', name: 'api_lucky', methods: ['GET'])]
    public function apiLucky(Request $request): Response
    {
        $max = max(1, $request->query->getInt('max', 100));
        $number = random_int(1, $max);

        return $this->json(['number' => $number, 'max' => $max]);
    }

    // Deterministic lucky number based on name (repeatable)
    #[Route('/lucky/from-name', name: 'lucky_from_name', methods: ['GET'])]
    public function fromName(Request $request): Response
    {
        $name = $request->query->get('name', '');
        $max  = max(1, $request->query->getInt('max', 100));
        $number = null;

        if ($name !== '') {
            // deterministic: hash the name and map into 1..max
            $hash = crc32(mb_strtolower(trim($name)));
            $number = ($hash % $max) + 1;
        }

        return $this->render('lucky/from_name.html.twig', [
            'name' => $name,
            'number' => $number,
            'max' => $max,
        ]);
    }
}
