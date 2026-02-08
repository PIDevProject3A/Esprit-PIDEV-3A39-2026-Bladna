<?php

namespace App\Command;

use App\Entity\User;
use App\Enum\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:user:create',
    description: 'Crée ou met à jour l’utilisateur mariemabbes098@gmail.com / mimi12345',
)]
class CreateUserCommand extends Command
{
    public function __construct(
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = 'mariemabbes098@gmail.com';
        $password = 'mimi12345';

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user instanceof User) {
            $user = new User();
            $user->setFirstName('Mariem');
            $user->setLastName('Abbes');
            $user->setEmail($email);
            $user->setUserType(UserType::DONOR);
            $this->em->persist($user);
            $io->success("Utilisateur créé : {$email}");
        } else {
            $io->note("Utilisateur existant mis à jour : {$email}");
        }

        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        $this->em->flush();

        $io->success("Mot de passe défini. Connecte-toi sur /login avec : {$email} / {$password}");

        return Command::SUCCESS;
    }
}
