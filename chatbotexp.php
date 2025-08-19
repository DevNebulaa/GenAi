<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Chat - Gen-E: Your AI Stylist</title>
  <link rel="stylesheet" href="chatbot.css">
  <link rel="stylesheet" href="base.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  

  <header>
    <nav class="navbar">
      <div class="logo">Gen-E</div>
      <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="outfit-picker.php">Outfit Picker</a></li>
        <li><a href="trending.php">Trending</a></li>
        <li><a href="chatbot.php" class="active">AI Chat</a></li>
      </ul>
    </nav>
  </header>

  <main>

  <div class="video-container">
    <video autoplay loop muted>
    <source src="home.mp4" type="video/mp4">

      Your browser does not support the video tag.
    </video>
  </div>

    <section class="chat-container">
      <div class="chat-header">
        <h1>AI Stylist Chat</h1>
        <p>Ask me anything about fashion and styling</p>
      </div>

      <div class="chat-messages" id="chat-messages">
        <div class="message bot-message fade-in">
          <div class="message-content">
            <p>Hello! I'm your AI stylist. How can I help you with your fashion needs today?</p>
            <span class="message-time">12:00 PM</span>
          </div>
        </div>
        <!-- Messages will be added here by JavaScript -->
      </div>

      <form class="chat-input" id="chat-form">
        <textarea id="user-input" placeholder="Ask about outfit recommendations..." rows="1"></textarea>
        <button id="send-button" class="send-button" type="submit">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="22" y1="2" x2="11" y2="13"></line>
            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
          </svg>
        </button>
      </form>
    </section>
  </main>

  <footer>
    <div class="footer-content">
      <div class="footer-logo">Gen-E</div>
      <div class="footer-links">
        <div class="footer-column">
          <h3>Pages</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="outfit-picker.php">Outfit Picker</a></li>
            <li><a href="trending.php">Trending</a></li>
            <li><a href="chatbot.php">AI Chat</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>About</h3>
          <ul>
            <li><a href="#">Our Story</a></li>
            <li><a href="#">How It Works</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>Contact</h3>
          <ul>
            <li><a href="mailto:gen-e@gmail.com">gen-e@gmail.com</a></li>
            <li><a href="tel:+9197111553342">+91 97111553342</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Gen-E. All rights reserved.</p>
    </div>
  </footer>
<script src="chatbot.js"></script>
</body>
</html>