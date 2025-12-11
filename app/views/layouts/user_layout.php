<?php
// Default title and flags
$title = isset($title) ? $title : 'User Panel';
$showFooter = isset($showFooter) ? $showFooter : true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="icon" href="<?= BASE_URL ?>/images/ucc_fav.ico" type="image/x-icon">

  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- ✅ Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/user.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/landing_page.css">
    
    <!-- ✅ Dynamic Theme CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.php">
    
    <!-- ✅ Tailwind (optional, if used) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      /* Chatbot Colors */
      --chatbot-orange: #ff6600;
      --chatbot-green: #004d00;
      --chatbot-orange-hover: #e55a00;
      --chatbot-green-hover: #003d00;
      --white: #ffffff;
    }

    /* Chatbot Styles */
    .chatbot-container {
      position: fixed;
      bottom: 90px;
      right: 25px;
      width: 350px;
      height: 500px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.2);
      z-index: 1000;
      display: none;
      flex-direction: column;
      overflow: hidden;
      border: 1px solid var(--chatbot-green);
    }

    .chatbot-container.active {
      display: flex;
    }

    .chatbot-header {
      background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
      color: var(--white);
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .chatbot-header h5 {
      margin: 0;
      font-size: 16px;
      font-weight: 600;
    }

    .chatbot-close {
      background: none;
      border: none;
      color: var(--white);
      font-size: 20px;
      cursor: pointer;
      padding: 0;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: background 0.3s;
    }

    .chatbot-close:hover {
      background: rgba(255,255,255,0.2);
    }

    .chatbot-messages {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      background: #f8f9fa;
    }

    .message {
      margin-bottom: 15px;
      display: flex;
    }

    .message.bot {
      justify-content: flex-start;
    }

    .message.user {
      justify-content: flex-end;
    }

    .message-content {
      max-width: 80%;
      padding: 12px 16px;
      border-radius: 18px;
      font-size: 14px;
      line-height: 1.4;
    }

    .message.bot .message-content {
      background: white;
      border: 1px solid #e0e0e0;
      border-bottom-left-radius: 5px;
      color: #333;
    }

    .message.user .message-content {
      background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
      color: var(--white);
      border-bottom-right-radius: 5px;
    }

    .chatbot-input {
      padding: 15px 20px;
      background: white;
      border-top: 1px solid #e0e0e0;
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .chatbot-input input {
      flex: 1;
      border: 1px solid #ddd;
      border-radius: 25px;
      padding: 12px 20px;
      outline: none;
      font-size: 14px;
    }

    .chatbot-input input:focus {
      border-color: var(--chatbot-orange);
    }

    .chatbot-send {
      background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
      color: var(--white);
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.2s;
      flex-shrink: 0;
    }

    .chatbot-send:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, var(--chatbot-green-hover) 0%, var(--chatbot-orange-hover) 100%);
    }

    .chatbot-send:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .chatbot-toggle {
      position: fixed;
      bottom: 25px;
      right: 25px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
      border: none;
      border-radius: 50%;
      color: var(--white);
      cursor: pointer;
      box-shadow: 0 5px 20px rgba(0, 77, 0, 0.4);
      z-index: 999;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      transition: all 0.3s ease;
    }

    .chatbot-toggle:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px rgba(255, 102, 0, 0.6);
      background: linear-gradient(135deg, var(--chatbot-green-hover) 0%, var(--chatbot-orange-hover) 100%);
    }

    .chatbot-toggle .badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--chatbot-orange);
      color: var(--white);
      border-radius: 50%;
      width: 20px;
      height: 20px;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    .typing-indicator {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 8px 12px;
    }

    .typing-dot {
      width: 6px;
      height: 6px;
      background-color: #666;
      border-radius: 50%;
      animation: typing-bounce 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }

    .suggestions-container {
      padding: 10px 20px;
      background: #f8f9fa;
      border-top: 1px solid #e0e0e0;
    }

    .suggestions-title {
      font-size: 12px;
      color: #666;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .suggestions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .suggestion-chip {
      background: white;
      border: 1px solid #ddd;
      border-radius: 20px;
      padding: 6px 12px;
      font-size: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      color: #333;
    }

    .suggestion-chip:hover {
      background: var(--chatbot-orange);
      color: white;
      border-color: var(--chatbot-orange);
      transform: translateY(-1px);
    }

    @keyframes typing-bounce {
      0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
      40% { transform: scale(1); opacity: 1; }
    }

    /* Responsive */
    @media (max-width: 576px) {
      .chatbot-container {
        width: calc(100vw - 40px);
        height: 70vh;
        right: 20px;
        bottom: 80px;
      }
      
      .suggestions {
        gap: 6px;
      }
      
      .suggestion-chip {
        padding: 5px 10px;
        font-size: 11px;
      }
    }
    
    
    /* ----------------- NETWORK PAGE ----------------- */
.network-page {
    margin-top: 80px;
    display: flex;
    flex-direction: column;
    height: calc(100vh - 80px); /* fill screen below header */
    position: relative;
}

/* Header */
.network-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
    margin-bottom: 10px;
    flex-shrink: 0; /* keep fixed height */
}

/* Tabs */
.network-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
    border-bottom: 1px solid #ddd;
    align-items: flex-end;
    padding: 0 15px;
    flex-shrink: 0;
}

/* Map + Sidebar container */
.network-body {
    flex: 1;
    display: flex;
    overflow: hidden;
}

/* Map */
.network-map {
    flex: 1;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Sidebar */
.sidebar-panel {
    background: #fff;
    width: 320px;
    padding: 15px;
    overflow-y: auto;
    box-shadow: -2px 0 10px rgba(0,0,0,0.1);
    flex-shrink: 0;
}

/* Burger menu (mobile only) */
.burger-menu {
    background: #198754;
    color: #fff;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 20px;
    display: none;
}

/* Mobile layout */
@media (max-width: 991px) {
    .network-body {
        position: relative;
    }

    .burger-menu {
        display: block;
    }

    .sidebar-panel {
        position: fixed;
        top: 0;
        right: -350px;
        height: 100%;
        border-radius: 0;
        transition: right 0.3s ease-in-out;
        z-index: 1200;
    }

    .sidebar-panel.open {
        right: 0;
    }

    #sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        z-index: 1100;
    }

    #sidebar-overlay.show {
        display: block;
    }
}

/* Tabs Container */
.tabs {
  display: flex;
  gap: 10px;
  padding: 10px 15px;
  border-bottom: 2px solid #eee;
  background: #f8fafc;
}

/* Tab Buttons */
.tab-btn {
  background: transparent;
  border: none;
  outline: none;
  font-size: 14px;
  font-weight: 600;
  padding: 8px 15px;
  cursor: pointer;
  color: #475569;
  border-radius: 6px 6px 0 0;
  transition: all 0.2s ease-in-out;
}

.tab-btn:hover {
  background: #e2e8f0;
  color: #198754;
}

/* Active Tab */
.tab-btn.active {
  background: #198754;
  color: #fff;
  box-shadow: 0 -2px 6px rgba(0,0,0,0.1) inset;
}



/* ----------------- INPUT ----------------- */
.search-network {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* ----------------- CITY LIST ----------------- */
.city-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.city-list li {
    margin-bottom: 12px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #198754;
    cursor: pointer;
    transition: all 0.3s ease;
}

.city-list li:hover {
    background: #e9f7ef;
    transform: translateX(3px);
}

.city-name {
    font-weight: 600;
    color: #2d6a4f;
    margin-bottom: 4px;
    display: block;
}

/* ----------------- CITY DETAILS ----------------- */
.city-details {
    font-size: 14px;
    color: #555;
}

.city-details .badge {
    font-size: 0.8rem;
    background: #198754;
    color: #fff;
    margin-right: 6px;
    padding: 3px 6px;
    border-radius: 4px;
}

/* ================= PROFILE PAGE ================= */
.profile-page {
    margin-top: 40px;
    padding: 20px;
}

/* Layout */
.profile-wrapper {
    display: flex;
    gap: 1rem;
    min-height: 80vh;
    padding-top: 60px;
    position: relative;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #fff;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    padding: 1rem;
}

/* Sidebar nav links */
.sidebar .nav-link {
    color: #495057;
    border-radius: 8px;
    margin-bottom: 10px;
    text-align: left;
    font-weight: 500;
    transition: all 0.3s ease;
    font-size: 15px;
    padding: 10px 12px;
}

.sidebar .nav-link:hover {
    background: #f1f3f5;
    color: #198754;
}

.sidebar .nav-link.active {
    background: #198754;
    color: #fff;
}

/* Responsive sidebar */
#profile-sidebar {
    transition: transform 0.3s ease-in-out;
}

@media (max-width: 767px) {
    #profile-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 75%;
        max-width: 260px;
        background: #fff;
        box-shadow: 2px 0 6px rgba(0,0,0,0.2);
        transform: translateX(-100%);
        z-index: 1050;
    }

    #profile-sidebar.open {
        transform: translateX(0);
    }
}

/* Overlay for mobile sidebar */
.profile-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.4);
    z-index: 1040;
}

.profile-overlay.show {
    display: block;
}

/* Profile main container */
.profile-container {
    flex: 1;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px;
}

/* Section titles */
.section-title {
    color: #2d6a4f;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

  </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <!-- ✅ Navbar -->
  <div class="orange-strip"></div>
  <div class="navbar-wrapper">
    <?php include __DIR__ . '/user_navbar.php'; ?>
  </div>

  <!-- ✅ Main content -->
  <main id="main-content" class="flex-grow-1 p-0">
    <?php 
      if (isset($content) && file_exists($content)) {
          include $content;
      } else {
          echo "<div class='text-center text-muted py-5'>⚠ No content found.</div>";
      }
    ?>
  </main>

  <!-- ✅ Footer -->
  <?php if ($showFooter): ?>
    <?php include __DIR__ . '/guest_footer.php'; ?>
  <?php endif; ?>

  <!-- ✅ Chatbot Floating Button -->
  <button class="chatbot-toggle" id="chatbotToggle">
    <i class="fas fa-comments"></i>
    <span class="badge" id="messageBadge" style="display: none;">1</span>
  </button>

  <!-- ✅ Chatbot Container -->
  <div class="chatbot-container" id="chatbotContainer">
    <div class="chatbot-header">
      <h5><i class="fas fa-robot me-2"></i>Ucc Alumni Chatbot</h5>
      <button class="chatbot-close" id="chatbotClose">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <div class="chatbot-messages" id="chatbotMessages">
      <div class="message bot">
        <div class="message-content">
          Hello! I'm your Uap. How can I help you today? 😊
        </div>
      </div>
    </div>
    
    <!-- ✅ Suggestions Section -->
    <div class="suggestions-container" id="suggestionsContainer">
      <div class="suggestions-title">Quick Questions:</div>
      <div class="suggestions" id="suggestions">
        <div class="suggestion-chip" data-question="TOR requirements">TOR Requirements</div>
        <div class="suggestion-chip" data-question="How to get TOR">Get TOR Steps</div>
        <div class="suggestion-chip" data-question="Events">Upcoming Events</div>
        <div class="suggestion-chip" data-question="Contact">Contact Info</div>
      </div>
    </div>
    
    <div class="chatbot-input">
      <input type="text" id="chatbotInput" placeholder="Type your message..." autocomplete="off">
      <button class="chatbot-send" id="chatbotSend">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>
  </div>

  <!-- ✅ JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?= BASE_URL ?>/js/script.js"></script>
  <script src="<?= BASE_URL ?>/js/digitalid.js"></script>

  <!-- ✅ Chatbot Script -->
  <script>
    class Chatbot {
      constructor() {
        this.container = document.getElementById('chatbotContainer');
        this.toggle = document.getElementById('chatbotToggle');
        this.close = document.getElementById('chatbotClose');
        this.messages = document.getElementById('chatbotMessages');
        this.input = document.getElementById('chatbotInput');
        this.send = document.getElementById('chatbotSend');
        this.badge = document.getElementById('messageBadge');
        this.suggestionsContainer = document.getElementById('suggestionsContainer');
        this.suggestions = document.getElementById('suggestions');
        
        this.isOpen = false;
        this.unreadMessages = 0;
        this.isTyping = false;
        
        // Quick question suggestions
        this.quickQuestions = [
            "Latest announcement",
            "Upcoming events", 
            "Job opportunities",
            "TOR requirements",
            "Certificate of Grades",
            "Diploma process",
            "Good Moral certificate",
            "Contact information"
        ];
        
        this.init();
      }
      
      init() {
        // Event listeners
        this.toggle.addEventListener('click', () => this.toggleChat());
        this.close.addEventListener('click', () => this.closeChat());
        this.send.addEventListener('click', () => this.sendMessage());
        this.input.addEventListener('keypress', (e) => {
          if (e.key === 'Enter') this.sendMessage();
        });
        
        // Suggestion chips event listeners
        this.suggestions.addEventListener('click', (e) => {
          if (e.target.classList.contains('suggestion-chip')) {
            const question = e.target.getAttribute('data-question');
            this.input.value = question;
            this.sendMessage();
          }
        });
        
        // Close chat when clicking outside
        document.addEventListener('click', (e) => {
          if (this.isOpen && 
              !this.container.contains(e.target) && 
              !this.toggle.contains(e.target)) {
            this.closeChat();
          }
        });
        
        // Update suggestions based on conversation
        this.updateSuggestions();
      }
      
      toggleChat() {
        if (this.isOpen) {
          this.closeChat();
        } else {
          this.openChat();
        }
      }
      
      openChat() {
        this.container.classList.add('active');
        this.isOpen = true;
        this.clearUnreadMessages();
        this.input.focus();
        
        // Scroll to bottom
        setTimeout(() => {
          this.messages.scrollTop = this.messages.scrollHeight;
        }, 100);
      }
      
      closeChat() {
        this.container.classList.remove('active');
        this.isOpen = false;
      }
      
      async sendMessage() {
        const message = this.input.value.trim();
        if (!message || this.isTyping) return;
        
        // Add user message
        this.addMessage(message, 'user');
        this.input.value = '';
        this.setInputState(true);
        
        // Hide suggestions after user sends a message
        this.hideSuggestions();
        
        // Show typing indicator
        this.showTypingIndicator();
        
        try {
          // Call your Python chatbot API
          const response = await this.callChatbotAPI(message);
          this.removeTypingIndicator();
          this.addMessage(response, 'bot');
          
          // Show relevant suggestions after bot response
          this.showRelevantSuggestions(message);
        } catch (error) {
          this.removeTypingIndicator();
          this.addMessage('Sorry, I encountered an error. Please try again.', 'bot');
          console.error('Chatbot error:', error);
        } finally {
          this.setInputState(false);
        }
      }
      
        async callChatbotAPI(message) {
        try {
            console.log('🔄 Sending message to chatbot:', message);
            
            const response = await fetch('<?= BASE_URL ?>/info_board/chatbot_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    message: message
                })
            });
            
            console.log('📡 Response status:', response.status);
            
            if (!response.ok) {
                // Try to get error details
                const errorText = await response.text();
                console.error('❌ Server error details:', errorText);
                throw new Error(`Server error: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('✅ Chatbot response received:', data);
            
            if (data && data.reply) {
                return data.reply;
            } else {
                throw new Error('Invalid response format');
            }
            
        } catch (error) {
            console.error('❌ Chatbot API error:', error);
            
            // More specific fallback responses based on the message
            const lowerMessage = message.toLowerCase();
            
            if (lowerMessage.includes('announcement')) {
                return "📢 **Latest Announcement**\n\nCurrently, there are no new announcements. Please check the announcements page regularly for updates!";
            } 
            else if (lowerMessage.includes('event')) {
                return "🎉 **Upcoming Events**\n\nNo events scheduled at the moment. Stay tuned for upcoming activities and gatherings!";
            }
            else if (lowerMessage.includes('career') || lowerMessage.includes('job')) {
                return "💼 **Career Opportunities**\n\nNo current job openings available. Check the careers page periodically for new opportunities!";
            }
            else if (lowerMessage.includes('tor') || lowerMessage.includes('transcript')) {
                return "📄 **Transcript of Records (TOR)**\n\nTo request a TOR:\n1. Complete request form\n2. Get departmental clearances\n3. Pay required fees\n4. Wait 3-5 working days\n5. Claim your document";
            }
            else if (lowerMessage.includes('cog') || lowerMessage.includes('certificate of grades')) {
                return "📄 **Certificate of Grades (COG)**\n\nTo request COG:\n1. Fill out request form\n2. Present valid ID\n3. Pay processing fee\n4. Wait 2-3 working days";
            }
            else if (lowerMessage.includes('hello') || lowerMessage.includes('hi')) {
                return "Hello! 👋 I'm here to help you with announcements, events, careers, and document requirements. What would you like to know?";
            }
            else if (lowerMessage.includes('help')) {
                return "I can help you with:\n\n• 📢 Latest announcements\n• 🎉 Upcoming events\n• 💼 Career opportunities\n• 📄 Document requirements\n\nJust ask me anything!";
            }
            else {
                return "I understand you're asking about: \"" + message + "\"\n\nI can help you with:\n• Announcements and news\n• Upcoming events\n• Career opportunities\n• Document requirements\n\nWhat specific information do you need?";
            }
        }
    }
        getFallbackResponse(message) {
            const lowerMessage = message.toLowerCase();
            
            if (lowerMessage.includes('announcement')) {
                return "📢 I can't access announcements right now. Please check the Announcements page for the latest updates!";
            } else if (lowerMessage.includes('event')) {
                return "🎉 Events data is temporarily unavailable. Please visit the Events page for upcoming activities!";
            } else if (lowerMessage.includes('career') || lowerMessage.includes('job')) {
                return "💼 Career information is currently unavailable. Check the Careers page for job opportunities!";
            } else if (lowerMessage.includes('document') || lowerMessage.includes('tor') || lowerMessage.includes('certificate')) {
                return "📄 Document requirements are temporarily unavailable. Please check the Documents section for requirements!";
            } else if (lowerMessage.includes('hello') || lowerMessage.includes('hi')) {
                return "Hello! How can I help you today? 😊";
            } else if (lowerMessage.includes('help')) {
                return "I can help you with announcements, events, careers, and document requirements! What would you like to know?";
            } else {
                return "I understand you said: \"" + message + "\". How can I assist you further?";
            }
        }
        
        getFallbackResponse(message) {
            const lowerMessage = message.toLowerCase();
            
            // Fallback responses when the API is unavailable
            if (lowerMessage.includes('event')) {
                return "🎉 I can't access events data right now, but you can check the Events page for upcoming activities!";
            } else if (lowerMessage.includes('announcement')) {
                return "📢 I'm unable to fetch announcements currently. Please visit the Announcements page for the latest updates!";
            } else if (lowerMessage.includes('career') || lowerMessage.includes('job')) {
                return "💼 Career data is temporarily unavailable. Check the Careers page for current job openings!";
            } else if (lowerMessage.includes('hello') || lowerMessage.includes('hi')) {
                return "Hello! How can I help you today? 😊";
            } else if (lowerMessage.includes('help')) {
                return "I can help you with announcements, events, careers, TOR requirements, and general information!";
            } else {
                return "I understand you said: \"" + message + "\". How can I assist you further?";
            }
        }
      
      addMessage(content, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}`;
            
            const contentDiv = document.createElement('div');
            contentDiv.className = 'message-content';
            
            // Check if content contains image URL
            const imageMatch = content.match(/🖼️ \*\*Image:\*\* (https?:\/\/[^\s]+)/);
            
            if (imageMatch) {
                // Remove the image indicator from text
                const textContent = content.replace(/🖼️ \*\*Image:\*\* https?:\/\/[^\s]+/, '').trim();
                
                // Create text content
                const textElement = document.createElement('div');
                textElement.textContent = textContent;
                textElement.style.marginBottom = '10px';
                contentDiv.appendChild(textElement);
                
                // Create image element
                const imgElement = document.createElement('img');
                imgElement.src = imageMatch[1];
                imgElement.alt = 'Announcement/Event Image';
                imgElement.style.maxWidth = '100%';
                imgElement.style.borderRadius = '8px';
                imgElement.style.marginTop = '8px';
                imgElement.style.border = '1px solid #ddd';
                contentDiv.appendChild(imgElement);
            } else {
                // Regular text message
                contentDiv.textContent = content;
            }
            
            messageDiv.appendChild(contentDiv);
            this.messages.appendChild(messageDiv);
            
            // Scroll to bottom
            this.messages.scrollTop = this.messages.scrollHeight;
            
            // Show notification badge if chat is closed
            if (sender === 'bot' && !this.isOpen) {
                this.showUnreadMessage();
            }
        }
      
      showTypingIndicator() {
        this.isTyping = true;
        
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot';
        typingDiv.id = 'typing-indicator';
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        
        const typingIndicator = document.createElement('div');
        typingIndicator.className = 'typing-indicator';
        typingIndicator.innerHTML = `
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        `;
        
        contentDiv.appendChild(typingIndicator);
        typingDiv.appendChild(contentDiv);
        this.messages.appendChild(typingDiv);
        
        this.messages.scrollTop = this.messages.scrollHeight;
      }
      
      removeTypingIndicator() {
        this.isTyping = false;
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
          typingIndicator.remove();
        }
      }
      
      updateSuggestions() {
        // Rotate suggestions periodically
        this.showRandomSuggestions();
      }
      
      showRandomSuggestions() {
        // Show 4 random quick questions
        const shuffled = [...this.quickQuestions].sort(() => 0.5 - Math.random());
        const selected = shuffled.slice(0, 4);
        
        this.suggestions.innerHTML = '';
        selected.forEach(question => {
          const chip = document.createElement('div');
          chip.className = 'suggestion-chip';
          chip.setAttribute('data-question', question);
          chip.textContent = question;
          this.suggestions.appendChild(chip);
        });
        
        this.showSuggestions();
      }
      
      showRelevantSuggestions(userMessage) {
        const lowerMessage = userMessage.toLowerCase();
        let relevantQuestions = [];
        
        // Determine relevant questions based on user message
        if (lowerMessage.includes('tor') || lowerMessage.includes('transcript')) {
          relevantQuestions = [
            "TOR processing time",
            "TOR fees",
            "How to get TOR",
            "Online TOR",
            "Urgent TOR"
          ];
        } else if (lowerMessage.includes('event') || lowerMessage.includes('announcement')) {
          relevantQuestions = [
            "Upcoming events",
            "Event registration",
            "Announcement details",
            "Event deadlines"
          ];
        } else if (lowerMessage.includes('contact') || lowerMessage.includes('office')) {
          relevantQuestions = [
            "Office hours",
            "Contact information",
            "Email address",
            "Phone number"
          ];
        } else {
          // Default general questions
          relevantQuestions = [
            "TOR requirements",
            "Events",
            "Contact information",
            "Office hours"
          ];
        }
        
        // Update suggestions with relevant questions
        this.suggestions.innerHTML = '';
        relevantQuestions.forEach(question => {
          const chip = document.createElement('div');
          chip.className = 'suggestion-chip';
          chip.setAttribute('data-question', question);
          chip.textContent = question;
          this.suggestions.appendChild(chip);
        });
        
        this.showSuggestions();
      }
      
      showSuggestions() {
        this.suggestionsContainer.style.display = 'block';
      }
      
      hideSuggestions() {
        this.suggestionsContainer.style.display = 'none';
      }
      
      setInputState(disabled) {
        this.input.disabled = disabled;
        this.send.disabled = disabled;
      }
      
      showUnreadMessage() {
        this.unreadMessages++;
        this.badge.textContent = this.unreadMessages;
        this.badge.style.display = 'flex';
      }
      
      clearUnreadMessages() {
        this.unreadMessages = 0;
        this.badge.style.display = 'none';
      }
    }
    
    // Initialize chatbot when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
      new Chatbot();
    });
  </script>

  <!-- ✅ Flash Messages -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: <?= json_encode($_SESSION['flash']) ?>,
        timer: 2500,
        showConfirmButton: false
      });
    </script>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <!-- ✅ Alerts Component -->
  <?php include __DIR__ . '/../components/alerts.php'; ?>

</body>
</html>