<?php
namespace Intelloctet\SkotoBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Intelloctet\SkotoBundle\Entity\Member;
use Intelloctet\SkotoBundle\Form\MemberType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/skoto')]
class SkotoController extends AbstractController
{
    #[Route(path: '', name: 'skoto_dashboard')]
    public function index(): Response
    {
        return $this->render('@Skoto/index.html.twig');
    }

    // ✅ On injecte l'interface (le contrat), pas l'entité Doctrine
    #[Route('/members', name: 'skoto_members', methods: ['GET'])]
    public function members(EntityManagerInterface $em): Response
    {
        $members = $em->getRepository(Member::class)->findAll();
        return $this->render('@Skoto/member/index.html.twig', [
            'members' => $members,
        ]);
    }

    #[Route('/new-member', name: 'skoto_member_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $member = new Member();
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($member);
            $em->flush();

            $this->addFlash('success', 'Le membre a bien été créé.');
            return $this->redirectToRoute('skoto_members');
        }

        return $this->render('@Skoto/member/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit-member', name: 'skoto_member_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Member $member, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Le membre a bien été modifié.');
            return $this->redirectToRoute('skoto_members');
        }

        return $this->render('@Skoto/member/edit.html.twig', [
            'form' => $form,
            'member' => $member,
        ]);
    }

    #[Route('/{id}', name: 'skoto_member_delete', methods: ['POST'])]
    public function delete(Request $request, Member $member, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$member->getId(), $request->request->get('_token'))) {
            $em->remove($member);
            $em->flush();
            $this->addFlash('success', 'Le membre a été supprimé.');
        }

        return $this->redirectToRoute('skoto_members');
    }
}