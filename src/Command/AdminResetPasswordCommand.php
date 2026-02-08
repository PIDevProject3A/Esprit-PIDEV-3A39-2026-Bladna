<?php

namespace App\Command;

use App\Entity\AdminAccount;
use App\Enum\AdminType;
use App\Repository\AdminAccountRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:admin:reset-password',
    description: 'Réinitialise le mot de passe d’un admin (ex: mariemabbes098@gmail.com → admin123)',
)]
class AdminResetPasswordCommand extends Command
{
    public function __construct(
        private AdminAccountRepository $adminRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = 'mariemabbes098@gmail.com';
        $newPassword = 'admin1234';

        $admin = $this->adminRepository->findOneBy(['email' => $email]);

        if (!$admin instanceof AdminAccount) {
            $admin = new AdminAccount();
            $admin->setFirstName('Responsable');
            $admin->setLastName('Évènements');
            $admin->setEmail($email);
            $admin->setAdminType(AdminType::EVENT_MANAGER);
            $this->em->persist($admin);
            $io->success("Compte admin créé pour {$email}");
        }

        $admin->setPassword($this->passwordHasher->hashPassword($admin, $newPassword));
        $this->em->flush();

        $io->success("Mot de passe pour {$email} défini à : {$newPassword}");
        $io->note('Connecte-toi sur /admin/login avec cet email et ce mot de passe.');

        return Command::SUCCESS;
    }
}
