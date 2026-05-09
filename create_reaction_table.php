<?php
$c = mysqli_connect('127.0.0.1', 'root', '', 'bladna');
if (!$c) die("Connection failed");

$sql = "CREATE TABLE IF NOT EXISTS forum_topic_reactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic_id INT NOT NULL,
    user_id INT NOT NULL,
    type ENUM('like', 'dislike') NOT NULL,
    UNIQUE KEY unique_user_topic (user_id, topic_id),
    CONSTRAINT fk_reaction_topic FOREIGN KEY (topic_id) REFERENCES forum_topics(id) ON DELETE CASCADE,
    CONSTRAINT fk_reaction_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($c, $sql)) {
    echo "REACTION_TABLE_CREATED";
} else {
    echo "ERROR:" . mysqli_error($c);
}
mysqli_close($c);
