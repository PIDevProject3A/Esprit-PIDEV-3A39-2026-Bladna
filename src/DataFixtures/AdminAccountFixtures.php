<?php

namespace App\DataFixtures;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminAccountFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new AdminAccount();
        $admin->setFirstName('Mohamed Ali');
        $admin->setLastName('Hamam');
        $admin->setEmail('dalihmem47@gmail.com');
        
        $admin->setAdminType(AdminType::USER_MANAGER);
        
        // Hash the password
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);

        $manager->persist($admin);
        $manager->flush();
    }
}
