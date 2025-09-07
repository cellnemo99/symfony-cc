<?php
namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Intervention;
use Symfony\Component\HttpFoundation\Request;

class InterventionController extends AbstractController
{
    #[Route('/', name: 'list')]
    public function index(EntityManagerInterface $em): Response
    {
        $interventions = $em->getRepository(Intervention::class)->findAll();

        return $this->render('index.html.twig', [
            'interventions' => $interventions,
        ]);
    }

    #[Route('/create', name: 'create')]
    public function create(): Response
    {
        return $this->render(view: 'create.html.twig');
    }

    #[Route('/store', name: 'store')]
    public function store(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $errors = [];

            $nom = trim($request->request->get('nom'));
            $prenom = trim($request->request->get('prenom'));
            $adresse = trim($request->request->get('adresse'));
            $telephone = trim($request->request->get('telephone'));
            $email = trim($request->request->get('email'));
            $description = trim($request->request->get('description'));
            $date = $request->request->get('date');
            $technicien = trim($request->request->get('technicien'));

            if (empty($nom)) $errors[] = "Le nom est obligatoire.";
            if (empty($prenom)) $errors[] = "Le prénom est obligatoire.";
            if (empty($adresse)) $errors[] = "L'adresse est obligatoire.";
            if (!preg_match('/^[0-9]{10}$/', $telephone)) $errors[] = "Téléphone invalide (10 chiffres).";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
            if (empty($description)) $errors[] = "La description est obligatoire.";
            if (empty($date)) $errors[] = "La date est obligatoire.";
            if (empty($technicien)) $errors[] = "Le technicien doit être sélectionné.";

            if (!empty($errors)) {
                foreach ($errors as $error) {
                    $this->addFlash('error', $error);
                }
                return $this->render('index.html.twig');
            }

            $intervention = new Intervention();
            $intervention->setNom($nom);
            $intervention->setPrenom($prenom);
            $intervention->setAdresse($adresse);
            $intervention->setTelephone($telephone);
            $intervention->setEmail($email);
            $intervention->setDescription($description);
            $intervention->setDateIntervention(new \DateTime($date));
            $intervention->setTechnicien($technicien);
            $intervention->setEtat('en cours');

            $em->persist($intervention);
            $em->flush();

            $this->addFlash('success', 'Intervention ajoutée avec succès !');
            return $this->redirectToRoute('create');
        }

        return $this->render('index.html.twig');
    }
}
