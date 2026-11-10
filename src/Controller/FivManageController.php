<?php
namespace Intelloctet\FivManageBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Intelloctet\FivManageBundle\Entity\Member;
use Intelloctet\FivManageBundle\Form\MemberType;
use Matsiro\Contracts\Skoto\MemberProviderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/fiv-manage')]
class FivManageController extends AbstractController
{
    #[Route(path: '', name: 'fiv_manage_dashboard')]
    public function index(): Response
    {
        return $this->render('@FivManage/index.html.twig');
    }

    // ✅ On injecte l'interface (le contrat), pas l'entité Doctrine
    #[Route('/members', name: 'fiv_manage_members', methods: ['GET'])]
    public function members(EntityManagerInterface $em): Response
    {
        $members = $em->getRepository(Member::class)->findAll();
        return $this->render('@FivManage/member/index.html.twig', [
            'members' => $members,
        ]);
    }

    #[Route('/new-member', name: 'fiv_manage_member_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $member = new Member();
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($member);
            $em->flush();

            $this->addFlash('success', 'Le membre a bien été créé.');
            return $this->redirectToRoute('fiv_manage_member_index');
        }

        return $this->render('@FivManage/member/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit-member', name: 'fiv_manage_member_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Member $member, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Le membre a bien été modifié.');
            return $this->redirectToRoute('fiv_manage_member_index');
        }

        return $this->render('@FivManage/member/edit.html.twig', [
            'form' => $form,
            'member' => $member,
        ]);
    }

    #[Route('/{id}', name: 'fiv_manage_member_delete', methods: ['POST'])]
    public function delete(Request $request, Member $member, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$member->getId(), $request->request->get('_token'))) {
            $em->remove($member);
            $em->flush();
            $this->addFlash('success', 'Le membre a été supprimé.');
        }

        return $this->redirectToRoute('fiv_manage_member_index');
    }
}