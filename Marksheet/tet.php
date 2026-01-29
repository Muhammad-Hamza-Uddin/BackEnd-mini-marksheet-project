    <?php
session_start();

// Initialize posts array in session if not exists
if (!isset($_SESSION['posts'])) {
    $_SESSION['posts'] = [
        [
            'id' => 1,
            'user' => 'John Doe',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face',
            'content' => 'Welcome to our mini social media platform! Share what\'s on your mind with everyone.',
            'timestamp' => '2 hours ago',
            'likes' => 12,
            'comments' => 3
        ]
    ];
}

// Handle new post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['post_content'])) {
    $new_post = [
        'id' => count($_SESSION['posts']) + 1,
        'user' => 'You',
        'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b372?w=150&h=150&fit=crop&crop=face',
        'content' => htmlspecialchars($_POST['post_content']),
        'timestamp' => 'Just now',
        'likes' => 0,
        'comments' => 0
    ];
    
    // Add new post to beginning of array
    array_unshift($_SESSION['posts'], $new_post);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Mini Media Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        /* Main Container */
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Post Creation Section */
        .post-creator {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .post-form {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .post-input-container {
            flex: 1;
        }

        .post-input {
            width: 100%;
            border: 2px solid #e1e5e9;
            border-radius: 25px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            resize: none;
            min-height: 80px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .post-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .post-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .post-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .post-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .post-button:active {
            transform: translateY(0);
        }

        /* Posts Feed */
        .posts-feed {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .post {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .post:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .post-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .post-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
            border: 2px solid #667eea;
        }

        .post-user-info h3 {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 0.2rem;
        }

        .post-timestamp {
            color: #888;
            font-size: 0.9rem;
        }

        .post-content {
            color: #444;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-size: 1rem;
        }

        .post-actions-bar {
            display: flex;
            justify-content: space-around;
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }

        .action-button {
            background: none;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            font-weight: 500;
        }

        .action-button:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .like-button:hover {
            color: #e74c3c;
        }

        .comment-button:hover {
            color: #3498db;
        }

        .share-button:hover {
            color: #2ecc71;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-container {
                padding: 0 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .container {
                padding: 0 1rem;
            }

            .post-creator, .post {
                padding: 1.5rem;
                margin-bottom: 1rem;
            }

            .post-form {
                flex-direction: column;
                gap: 1rem;
            }

            .avatar {
                align-self: flex-start;
            }

            .post-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .post-actions-bar {
                flex-direction: column;
                gap: 0.5rem;
            }

            .action-button {
                justify-content: center;
                padding: 0.8rem;
            }
        }

        /* Animation for new posts */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .post.new-post {
            animation: slideIn 0.5s ease-out;
        }

        .emoji {
            font-style: normal;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">SocialConnect</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#explore">Explore</a></li>
                <li><a href="#notifications">Notifications</a></li>
                <li><a href="#profile">Profile</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Post Creator -->
        <div class="post-creator">
            <form method="POST" class="post-form">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b372?w=150&h=150&fit=crop&crop=face" alt="Your Avatar" class="avatar">
                <div class="post-input-container">
                    <textarea name="post_content" class="post-input" placeholder="What's on your mind?" required></textarea>
                    <div class="post-actions">
                        <div style="color: #888; font-size: 0.9rem;">
                            <span class="emoji">😊</span> Share your thoughts with the community
                        </div>
                        <button type="submit" class="post-button">Share Post</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Posts Feed -->
        <div class="posts-feed">
            <?php foreach ($_SESSION['posts'] as $index => $post): ?>
            <div class="post <?php echo $index === 0 && $_SERVER['REQUEST_METHOD'] === 'POST' ? 'new-post' : ''; ?>">
                <div class="post-header">
                    <img src="<?php echo htmlspecialchars($post['avatar']); ?>" alt="<?php echo htmlspecialchars($post['user']); ?>" class="post-avatar">
                    <div class="post-user-info">
                        <h3><?php echo htmlspecialchars($post['user']); ?></h3>
                        <div class="post-timestamp"><?php echo htmlspecialchars($post['timestamp']); ?></div>
                    </div>
                </div>
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>
                <div class="post-actions-bar">
                    <button class="action-button like-button">
                        <span class="emoji">❤</span> Like (<?php echo $post['likes']; ?>)
                    </button>
                    <button class="action-button comment-button">
                        <span class="emoji">💬</span> Comment (<?php echo $post['comments']; ?>)
                    </button>
                    <button class="action-button share-button">
                        <span class="emoji">🔄</span> Share
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Add some interactivity to buttons
        document.querySelectorAll('.action-button').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Add a small animation feedback
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 100);

                // Simple feedback for demonstration
                if (this.classList.contains('like-button')) {
                    const likeText = this.textContent;
                    const currentLikes = parseInt(likeText.match(/\((\d+)\)/)[1]);
                    this.innerHTML = <span class="emoji">❤</span> Like (${currentLikes + 1});
                    this.style.color = '#e74c3c';
                }
            });
        });

        // Auto-resize textarea
        document.querySelector('.post-input').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(80, this.scrollHeight) + 'px';
        });
    </script>
</body>
</html>