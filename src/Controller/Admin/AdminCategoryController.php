<?php

namespace App\Controller\Admin;

use App\Entity\ForumCategory;
use App\Form\Forum\ForumCategoryType;
use App\Repository\ForumCategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/forum/categories')]
class AdminCategoryController extends AbstractController
{
    #[Route('', name: 'app_admin_forum_categories', methods: ['GET'])]
    public function index(ForumCategoryRepository $categoryRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $categories = $categoryRepository->findOrdered();

        return $this->render('admin/forum/categories/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/new', name: 'app_admin_forum_category_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $category = new ForumCategory();
        $form = $this->createForm(ForumCategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Générer le slug automatiquement si vide
            if (empty($category->getSlug())) {
                $slug = $slugger->slug($category->getName())->lower();
                $category->setSlug($slug);
            }

            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Category created successfully.');

            return $this->redirectToRoute('app_admin_forum_categories');
        }

        return $this->render('admin/forum/categories/form.html.twig', [
            'form' => $form->createView(),
            'is_edit' => false,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_forum_category_edit', methods: ['GET', 'POST'])]
    public function edit(
        ForumCategory $category,
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $form = $this->createForm(ForumCategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Générer le slug automatiquement si vide
            if (empty($category->getSlug())) {
                $slug = $slugger->slug($category->getName())->lower();
                $category->setSlug($slug);
            }

            $em->flush();

            $this->addFlash('success', 'Category updated successfully.');

            return $this->redirectToRoute('app_admin_forum_categories');
        }

        return $this->render('admin/forum/categories/form.html.twig', [
            'form' => $form->createView(),
            'category' => $category,
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_forum_category_delete', methods: ['POST'])]
    public function delete(
        ForumCategory $category,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($category->getTopics()->count() > 0) {
            $this->addFlash('danger', 'Cannot delete this category because it contains topics.');
            return $this->redirectToRoute('app_admin_forum_categories');
        }

        if ($this->isCsrfTokenValid('delete_category_'.$category->getId(), $request->request->get('_token'))) {
            $em->remove($category);
            $em->flush();
            $this->addFlash('success', 'Category deleted successfully.');
        }

        return $this->redirectToRoute('app_admin_forum_categories');
    }
}


