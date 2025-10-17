<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AddEditAuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    public $authors = array(
        array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' =>
        'victor.hugo@gmail.com ', 'nb_books' => 100),
        array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => ' William Shakespeare', 'email' =>
        ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
        array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' =>
        'taha.hussein@gmail.com', 'nb_books' => 300),
        );
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }

    #[Route('/author/list', name:'app_author_list')]
    public function authorList(AuthorRepository $authorRepository): Response {
        $authorsDB= $authorRepository->findAll();
        return $this->render('author/list.html.twig', [
            'authors' => $authorsDB
        ]);
    }

    #[Route('/author/details/{id}', name:'app_author_details')]
    public function authorDetails($id, AuthorRepository $authorRepository): Response {
        /*$author=null;
        foreach ($this->authors as $a) {
            if ($a['id'] == $id) {
                $author= $a;
                break;
            }
        }*/
        $authorDB= $authorRepository->find($id);
        return $this->render('author/details.html.twig', [
            "title" => "Author Details",
            'author' => $authorDB
        ]);
    }

    #[Route('/author/search/{username}', name:'app_author_search')]
    public function authorSearch($username, AuthorRepository $authorRepository): Response {
        $author = $authorRepository->findOneByUsername($username);
        //dd($author);
        return $this->render('author/details.html.twig', [
            "title" => "Search Author By Username",
            'author' => $author
        ]);
    }

    #[Route('/author/add/{email}', name:'app_author_add')]
    public function addAuthor($email, EntityManagerInterface $em): void {
        $author = new Author();
        $author->setUsername('ABC');
        $author->setEmail($email);
        $author->setPicture('/images/ABC.jpg');
        $author->setNbBooks(10);
        $em->persist($author);
        $em->flush();
        dd($author);
    }

    #[Route('/author/create', name:'app_author_create')]
    public function createAuthor(Request $request, EntityManagerInterface $em){
        $author = new Author();
        //$author->setUsername('Defaulttt');
        $form = $this->createForm(AddEditAuthorType::class, $author);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //dd($author);
            dump($author);
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_author_list');
        }
        return $this->render('author/form.html.twig', [
            "title" => "Create a new Author",
            "form" => $form
        ]);
    }

    #[Route('/author/edit/{id}', name:'app_author_edit')]
    public function editAuthor($id, AuthorRepository $authorRepository, EntityManagerInterface $em){
        $author = $authorRepository->find($id);
        $author->setUsername('Edited Name 222222');
        //$em->persist($author);
        $em->flush();
        dd($author);
    }

    #[Route('/author/update/{id}', name:'app_author_update')]
    public function updateAuthor($id, Request $request, EntityManagerInterface $em, AuthorRepository $authorRepository){
        $author = $authorRepository->find( $id );
        //$author->setUsername('Defaulttt');
        $form = $this->createForm(AddEditAuthorType::class, $author);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //dd($author);
            //dump($author);
            //$em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_author_list');
        }
        return $this->render('author/form.html.twig', [
            "title" => "Update Author",
            "form" => $form
        ]);
    }

    #[Route('/author/delete/{id}', name:'app_author_delete')]
    public function deleteAuthor($id, AuthorRepository $authorRepository, EntityManagerInterface $em){
        $author = $authorRepository->find($id);
        $em->remove($author);
        $em->flush();
        return $this->redirectToRoute('app_author_list');
        //dd("Author Deleted");
    }
}
