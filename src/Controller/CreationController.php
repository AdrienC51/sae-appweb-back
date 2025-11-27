<?php

namespace App\Controller;

use App\Entity\Hunt;
use App\Entity\Puzzle;
use App\Form\PuzzleAnswer\PuzzleMcqType;
use App\Form\PuzzleAnswer\PuzzleTextType;
use Doctrine\ORM\EntityManagerInterface;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreationController extends AbstractController
{
    #[Route('/create', name: 'app_creation')]
    public function index(): Response
    {
        return $this->render('creation/index.html.twig');
    }

    #[Route('/create/team', name: 'app_creation_team')]
    public function team(): Response
    {
        return $this->render('creation/team.html.twig', [
            'controller_name' => 'CreationController',
        ]);
    }

    #[Route('/create/hunt', name: 'app_creation_hunt')]
    public function hunt(): Response
    {
        return $this->render('creation/hunt.html.twig', [
            'controller_name' => 'CreationController',
        ]);
    }

    #[Route('/create/puzzle', name: 'app_creation_puzzle')]
    public function puzzle(): Response
    {
        $randomString = bin2hex(random_bytes(16));

        return $this->render('creation/puzzle/index.html.twig', [
            'randomString' => $randomString,
        ]);
    }

    #[Route('/hunt/{id}/puzzle/new/txt', name: 'hunt_puzzle_new_txt')]
    public function newTextPuzzle(Hunt $hunt, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PuzzleTextType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $puzzle = new Puzzle();

            $puzzle->setTitle($data['title']);
            $puzzle->setContent($data['question']);
            $puzzle->setTypeAnswer('txt');
            $puzzle->setAnswerContent([
                'answer' => $data['answer'],
            ]);
            $puzzle->setHunt($hunt);

            $currentIndex = $hunt->getPuzzles()->count();
            $puzzle->setIndex($currentIndex + 1);

            $em->persist($puzzle);
            $em->flush();

            return $this->redirectToRoute('app_creation_hunt', [
                'id' => $hunt->getId(),
            ]);
        }

        return $this->render('creation/puzzle/txt.html.twig', [
            'form' => $form->createView(),
            'hunt' => $hunt,
        ]);
    }

    #[Route('/hunt/{id}/puzzle/new/mcq', name: 'hunt_puzzle_new_mcq')]
    public function newMcqPuzzle(Hunt $hunt, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PuzzleMcqType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $answers = [];
            for ($i = 1; $i <= 8; ++$i) {
                $labelKey = 'answer'.$i;
                $isCorrectKey = 'answer'.$i.'IsCorrect';

                if (!empty($data[$labelKey])) {
                    $answers[] = [
                        'label' => $data[$labelKey],
                        'isCorrect' => !empty($data[$isCorrectKey]),
                    ];
                }
            }

            $puzzle = new Puzzle();

            $puzzle->setTitle(mb_substr($data['question'], 0, 100));
            $puzzle->setContent($data['question']);
            $puzzle->setTypeAnswer('mcq');
            $puzzle->setAnswerContent($answers);
            $puzzle->setHunt($hunt);

            $currentIndex = $hunt->getPuzzles()->count();
            $puzzle->setIndex($currentIndex + 1);

            $em->persist($puzzle);
            $em->flush();

            return $this->redirectToRoute('app_creation_hunt', [
                'id' => $hunt->getId(),
            ]);
        }

        return $this->render('creation/puzzle/mcq.html.twig', [
            'form' => $form->createView(),
            'hunt' => $hunt,
        ]);
    }

    #[Route('/create/puzzle/qrc', name: 'app_creation_qrc_puzzle')]
    public function qrc_puzzle(): Response
    {
        $randomString = bin2hex(random_bytes(16));

        /* QR code creation using Endroid - usage TBD
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $randomString,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        $result = $builder->build();
        */
        return $this->render('creation/puzzle/qrc.html.twig', [
            'randomString' => $randomString,
        ]);
    }

    #[Route('/create/puzzle/qrc/download/{randomString}', name: 'app_creation_qrc_dl')]
    public function qrc_download(string $randomString): Response
    {
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $randomString,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        $result = $builder->build();

        $response = new Response($result->getString());
        $response->headers->set('Content-Type', 'image/png');
        $response->headers->set('Content-Disposition', 'attachment; filename="qrcode.png"');

        return $response;
    }

    #[Route('/create/puzzle/gps', name: 'app_creation_gps_puzzle')]
    public function gps_puzzle(): Response
    {
        return $this->render('creation/puzzle/gps.html.twig');
    }
}
