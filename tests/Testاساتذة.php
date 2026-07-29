<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProfesseurController;
use App\Repository\ProfesseurRepository;
use App\Entity\Professeur;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestProfesseur extends TestCase
{
    private $professeurController;
    private $professeurRepository;
    private $professeur;

    protected function setUp(): void
    {
        $this->professeur = new Professeur();
        $this->professeur->setId(1);
        $this->professeur->setNom('Nom');
        $this->professeur->setPrenom('Prenom');

        $this->professeurRepository = $this->createMock(ProfesseurRepository::class);
        $this->professeurRepository
            ->method('findAll')
            ->willReturn([$this->professeur]);

        $this->professeurController = new ProfesseurController($this->professeurRepository);
    }

    public function testGetProfesseurs()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->professeurController->getProfesseurs($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetProfesseur()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->professeurController->getProfesseur($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateProfesseur()
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->request->set('nom', 'Nom');
        $request->request->set('prenom', 'Prenom');
        $response = $this->professeurController->createProfesseur($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateProfesseur()
    {
        $request = new Request();
        $request->setMethod('PUT');
        $request->request->set('nom', 'Nom');
        $request->request->set('prenom', 'Prenom');
        $response = $this->professeurController->updateProfesseur($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProfesseur()
    {
        $request = new Request();
        $request->setMethod('DELETE');
        $response = $this->professeurController->deleteProfesseur($request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testGetProfesseurNotFound()
    {
        $this->professeurRepository
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->setMethod('GET');
        $this->expectException(NotFoundHttpException::class);
        $this->professeurController->getProfesseur($request, 1);
    }
}



// ProfesseurController.php

namespace App\Controller;

use App\Repository\ProfesseurRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProfesseurController
{
    private $professeurRepository;

    public function __construct(ProfesseurRepository $professeurRepository)
    {
        $this->professeurRepository = $professeurRepository;
    }

    public function getProfesseurs(Request $request)
    {
        return new Response(json_encode($this->professeurRepository->findAll()), Response::HTTP_OK);
    }

    public function getProfesseur(Request $request, $id)
    {
        $professeur = $this->professeurRepository->find($id);
        if (!$professeur) {
            throw new NotFoundHttpException('Professeur not found');
        }
        return new Response(json_encode($professeur), Response::HTTP_OK);
    }

    public function createProfesseur(Request $request)
    {
        $nom = $request->request->get('nom');
        $prenom = $request->request->get('prenom');
        $professeur = new Professeur();
        $professeur->setNom($nom);
        $professeur->setPrenom($prenom);
        $this->professeurRepository->save($professeur);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateProfesseur(Request $request, $id)
    {
        $professeur = $this->professeurRepository->find($id);
        if (!$professeur) {
            throw new NotFoundHttpException('Professeur not found');
        }
        $nom = $request->request->get('nom');
        $prenom = $request->request->get('prenom');
        $professeur->setNom($nom);
        $professeur->setPrenom($prenom);
        $this->professeurRepository->save($professeur);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteProfesseur(Request $request, $id)
    {
        $this->professeurRepository->remove($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}