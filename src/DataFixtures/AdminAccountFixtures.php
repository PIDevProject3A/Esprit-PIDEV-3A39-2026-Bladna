<?php

namespace App\DataFixtures;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AdminAccountFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $admin = new AdminAccount();
        $admin->setFirstName('mohamed ali');
        $admin->setLastName('hamam');
        $admin->setEmail('dalihmem47@gmail.com');
        $admin->setAdminType(AdminType::USER_MANAGER);

        $manager->persist($admin);
        $manager->flush();
    }
}
