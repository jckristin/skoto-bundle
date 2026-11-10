<?php
namespace Intelloctet\FivManageBundle\Service\Provider;

use Doctrine\ORM\EntityManagerInterface;
use Intelloctet\FivManageBundle\Entity\Member;
use Matsiro\Contracts\Skoto\MemberItem;
use Matsiro\Contracts\Skoto\MemberProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

// ✅ On dit à Symfony : "Quand on demande MemberProviderInterface, donne cette classe"
#[AsAlias(MemberProviderInterface::class)]
class FivMemberProvider implements MemberProviderInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function getAllMembers(): array
    {
        $members = $this->em->getRepository(Member::class)->findAll();

        $items = [];
        foreach ($members as $member) {
            $items[] = new MemberItem(
                id: $member->getId(),
                firstname: $member->getFirstname(),
                lastname: $member->getLastname(),
                nickname: $member->getNickname(),
                gender: $member->getGender(),
                birthdate: $member->getBirthdate()->format('Y-m-d'),
                fathername: $member->getFathername(),
                mothername: $member->getMothername(),
                email: $member->getEmail(),
                phone: $member->getPhone(),
                address: $member->getAddress(),
                role: $member->getRole(),
                status: $member->getStatus(),
                avatarUrl: $member->getAvatarUrl(),
            );
        }

        return $items;
    }

    public function countActiveMembers(): int
    {
        return $this->em->getRepository(Member::class)->count(['status' => 'actif']);
    }
}