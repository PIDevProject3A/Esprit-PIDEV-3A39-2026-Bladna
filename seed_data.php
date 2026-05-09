<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

// 1. Nettoyage rapide pour un test propre (Optionnel, mais mieux pour le Seed)
// mysqli_query($c, "DELETE FROM forum_responses");
// mysqli_query($c, "DELETE FROM forum_topics");

// 2. Récupération d'un auteur valide
$resUser = mysqli_query($c, "SELECT id FROM users LIMIT 1");
$user = mysqli_fetch_assoc($resUser);
$authorId = $user ? $user['id'] : 1;

// 3. Création/Récupération des catégories
$categories = ['🌿 Écologie', '📅 Événements', '🤝 Entraide', '🚨 Sécurité'];
foreach ($categories as $cat) {
    mysqli_query($c, "INSERT IGNORE INTO forum_categories (name, slug, description) VALUES ('$cat', '".strtolower(str_replace(' ', '-', $cat))."', 'Discussion sur $cat')");
}

$resCat = mysqli_query($c, "SELECT id FROM forum_categories LIMIT 1");
$catId = mysqli_fetch_assoc($resCat)['id'];

// 4. Insertion des Sujets
$topics = [
    [
        'title' => 'Initiative : Nettoyage du parc central ce samedi !',
        'content' => 'Bonjour à tous, je propose que nous nous réunissions samedi à 10h pour ramasser les déchets dans le parc. Qui est partant ? #BladnaPropre',
        'image' => 'https://images.unsplash.com/photo-1595273670150-db0a3d39074f?q=80&w=500',
        'status' => 'approved'
    ],
    [
        'title' => 'Problème de tri sélectif - Rue des Fleurs',
        'content' => 'Les bacs jaunes ne sont pas passés cette semaine. Est-ce que quelqu\'un d\'autre a remarqué ce souci ?',
        'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=500',
        'status' => 'waiting review'
    ]
];

foreach ($topics as $t) {
    $sql = "INSERT INTO forum_topics (title, content, author_id, category_id, image_path, status, created_at, like_count) 
            VALUES ('".addslashes($t['title'])."', '".addslashes($t['content'])."', $authorId, $catId, '{$t['image']}', '{$t['status']}', NOW(), ".rand(5, 15).")";
    mysqli_query($c, $sql);
    $topicId = mysqli_insert_id($c);
    
    // 5. Ajout de réponses pour le premier sujet
    if ($t['status'] == 'approved') {
        mysqli_query($c, "INSERT INTO forum_responses (content, topic_id, author_id, status, created_at, like_count) 
                         VALUES ('Superbe idée ! Je ramène des sacs poubelles.', $topicId, $authorId, 'approved', NOW(), 3)");
        mysqli_query($c, "INSERT INTO forum_responses (content, topic_id, author_id, status, created_at, like_count) 
                         VALUES ('Je serai présent avec mes enfants pour les sensibiliser.', $topicId, $authorId, 'approved', NOW(), 5)");
    }
}

echo "SEED_DATA_INJECTED_SUCCESSFULLY";
mysqli_close($c);
