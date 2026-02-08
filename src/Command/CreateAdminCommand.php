<?php

namespace App\Command;

use App\Entity\User;
use App\Enum\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crée un utilisateur pour se connecter',
)]
class CreateAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $user = new User();
        
        // Configuration de l'utilisateur selon votre entité User.php
        $user->setEmail('admin@bledna.com');
        $user->setFirstName('Admin');
        $user->setLastName('Bledna');
        
        // On utilise l'Enum UserType. 
        // Note: J'utilise 'ADMIN' ou le premier cas disponible, adaptez si nécessaire
        $user->setUserType(UserType::cases()[0]); 

        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            '123456'
        );
        $user->setPassword($hashedPassword);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $output->writeln('✅ Utilisateur créé avec succès !');
        $output->writeln('Email: admin@bledna.com');
        $output->writeln('Mot de passe: 123456');

        return Command::SUCCESS;
    }
}