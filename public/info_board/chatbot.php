<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UCC Alumni Chatbot</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<style>
  :root {
    --chatbot-orange: #ff6600;
    --chatbot-green: #004d00;
    --chatbot-orange-hover: #e55a00;
    --chatbot-green-hover: #003d00;
    --white: #ffffff;
  }

  html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    width: 100%;
    font-family: "Segoe UI", sans-serif;
    background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
  }

  /* Fullscreen chat container */
  .chat-container {
    display: flex;
    flex-direction: column;
    height: 100vh;
    width: 100vw;
    background: white;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
  }

  .chat-header {
    background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
    color: var(--white);
    text-align: center;
    padding: 20px;
    font-weight: 600;
    flex-shrink: 0;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .chat-header i {
    font-size: 20px;
  }

  .chat-body {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
    background: #f8f9fa;
  }

  .message {
    max-width: 80%;
    padding: 12px 16px;
    border-radius: 18px;
    font-size: 14px;
    line-height: 1.4;
    word-wrap: break-word;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  .user { 
    align-self: flex-end; 
    background: linear-gradient(135deg, var(--chatbot-green) 0%, var(--chatbot-orange) 100%);
    color: var(--white);
    border-bottom-right-radius: 5px;
  }

  .bot { 
    align-self: flex-start; 
    background: white;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 5px;
    color: #333;
  }

  .chat-footer {
    display: flex;
    border-top: 1px solid #e0e0e0;
    flex-shrink: 0;
    background: #fff;
    padding: 15px 20px;
    gap: 10px;
    align-items: center;
  }

  .chat-footer input {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 25px;
    padding: 12px 20px;
    outline: none;
    font-size: 14px;
  }

  .chat-footer input:focus {
    border-color: var(--chatbot-orange);
  }

  .chat-footer button {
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

  .chat-footer button:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, var(--chatbot-green-hover) 0%, var(--chatbot-orange-hover) 100%);
  }

  .chat-footer button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
  }

  /* Suggestions */
  .suggestions-container {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
    flex-shrink: 0;
  }

  .suggestions-title {
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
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
    padding: 8px 16px;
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

  /* Typing indicator */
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

  @keyframes typing-bounce {
    0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
    40% { transform: scale(1); opacity: 1; }
  }

  /* Image styling */
  .message-image {
    max-width: 100%;
    border-radius: 8px;
    margin-top: 8px;
    border: 1px solid #ddd;
    display: block;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .message {
      max-width: 90%;
    }
    
    .chat-body {
      padding: 15px;
    }
    
    .suggestions {
      gap: 6px;
    }
    
    .suggestion-chip {
      padding: 6px 12px;
      font-size: 11px;
    }
  }
</style>
</head>
<body>

<div class="chat-container">
  <div class="chat-header">
    <i class="fas fa-robot"></i>
    UCC Alumni Chatbot
  </div>

  <div class="chat-body" id="chatBody">
    <div class="message bot">
      Hello! 👋 I'm your UCC Alumni Assistant. I can help you with announcements, events, career opportunities, and document requirements. What would you like to know?
    </div>
  </div>

  <!-- Suggestions Section -->
  <div class="suggestions-container" id="suggestionsContainer">
    <div class="suggestions-title">Quick Questions:</div>
    <div class="suggestions" id="suggestions">
      <div class="suggestion-chip" data-question="Latest announcement">Latest Announcement</div>
      <div class="suggestion-chip" data-question="Upcoming events">Upcoming Events</div>
      <div class="suggestion-chip" data-question="Job opportunities">Job Opportunities</div>
      <div class="suggestion-chip" data-question="TOR requirements">TOR Requirements</div>
    </div>
  </div>

  <div class="chat-footer">
    <input type="text" id="userInput" placeholder="Type your message..." autocomplete="off">
    <button id="sendBtn">
      <i class="fas fa-paper-plane"></i>
    </button>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const chatBody = document.getElementById('chatBody');
  const userInput = document.getElementById('userInput');
  const sendBtn = document.getElementById('sendBtn');
  const suggestionsContainer = document.getElementById('suggestionsContainer');
  const suggestions = document.getElementById('suggestions');

  let isTyping = false;

  // Quick questions suggestions
  const quickQuestions = [
    "Latest announcement",
    "Upcoming events", 
    "Job opportunities",
    "TOR requirements",
    "Certificate of Grades",
    "Diploma process",
    "Good Moral certificate",
    "Contact information"
  ];

  function showRandomSuggestions() {
    const shuffled = [...quickQuestions].sort(() => 0.5 - Math.random());
    const selected = shuffled.slice(0, 4);
    
    suggestions.innerHTML = '';
    selected.forEach(question => {
      const chip = document.createElement('div');
      chip.className = 'suggestion-chip';
      chip.setAttribute('data-question', question);
      chip.textContent = question;
      suggestions.appendChild(chip);
    });
  }

  function showRelevantSuggestions(userMessage) {
    const lowerMessage = userMessage.toLowerCase();
    let relevantQuestions = [];
    
    if (lowerMessage.includes('tor') || lowerMessage.includes('transcript') || lowerMessage.includes('document')) {
      relevantQuestions = [
        "TOR processing time",
        "TOR fees",
        "How to get TOR",
        "Online TOR",
        "Certificate of Grades"
      ];
    } else if (lowerMessage.includes('event') || lowerMessage.includes('announcement')) {
      relevantQuestions = [
        "Upcoming events",
        "Event registration",
        "Announcement details",
        "Latest news"
      ];
    } else if (lowerMessage.includes('career') || lowerMessage.includes('job')) {
      relevantQuestions = [
        "Job openings",
        "Career fair",
        "Hiring companies",
        "Application process"
      ];
    } else {
      relevantQuestions = [
        "TOR requirements",
        "Latest announcement",
        "Upcoming events",
        "Contact information"
      ];
    }
    
    suggestions.innerHTML = '';
    relevantQuestions.forEach(question => {
      const chip = document.createElement('div');
      chip.className = 'suggestion-chip';
      chip.setAttribute('data-question', question);
      chip.textContent = question;
      suggestions.appendChild(chip);
    });
  }

  function addMessage(content, sender) {
    const div = document.createElement('div');
    div.className = `message ${sender}`;
    
    // Check if content contains image URL
    const imageMatch = content.match(/🖼️ \*\*Image:\*\* (https?:\/\/[^\s]+)/);
    
    if (imageMatch) {
      // Remove the image indicator from text
      const textContent = content.replace(/🖼️ \*\*Image:\*\* https?:\/\/[^\s]+/, '').trim();
      
      // Create text content
      const textElement = document.createElement('div');
      textElement.textContent = textContent;
      textElement.style.marginBottom = '10px';
      div.appendChild(textElement);
      
      // Create image element
      const imgElement = document.createElement('img');
      imgElement.src = imageMatch[1];
      imgElement.alt = 'Announcement/Event Image';
      imgElement.className = 'message-image';
      div.appendChild(imgElement);
    } else {
      // Regular text message
      div.textContent = content;
    }
    
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
  }

  function showTypingIndicator() {
    isTyping = true;
    
    const typingDiv = document.createElement('div');
    typingDiv.className = 'message bot';
    typingDiv.id = 'typing-indicator';
    
    const typingIndicator = document.createElement('div');
    typingIndicator.className = 'typing-indicator';
    typingIndicator.innerHTML = `
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
    `;
    
    typingDiv.appendChild(typingIndicator);
    chatBody.appendChild(typingDiv);
    chatBody.scrollTop = chatBody.scrollHeight;
  }

  function removeTypingIndicator() {
    isTyping = false;
    const typingIndicator = document.getElementById('typing-indicator');
    if (typingIndicator) {
      typingIndicator.remove();
    }
  }

  function setInputState(disabled) {
    userInput.disabled = disabled;
    sendBtn.disabled = disabled;
  }

  async function sendMessage() {
    const text = userInput.value.trim();
    if (!text || isTyping) return;
    
    addMessage(text, 'user');
    userInput.value = '';
    setInputState(true);
    
    // Hide suggestions after user sends a message
    suggestionsContainer.style.display = 'none';
    
    // Show typing indicator
    showTypingIndicator();
    
    try {
      // Use the same chatbot API
      const response = await fetch('chatbot_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: text })
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();
      removeTypingIndicator();
      addMessage(data.reply, 'bot');
      
      // Show relevant suggestions after bot response
      showRelevantSuggestions(text);
      suggestionsContainer.style.display = 'block';
      
    } catch (error) {
      console.error('Chatbot error:', error);
      removeTypingIndicator();
      addMessage('Sorry, I encountered an error. Please try again.', 'bot');
      suggestionsContainer.style.display = 'block';
    } finally {
      setInputState(false);
    }
  }

  // Event listeners
  sendBtn.onclick = sendMessage;
  
  userInput.addEventListener('keypress', e => {
    if (e.key === 'Enter') sendMessage();
  });

  // Suggestion chips event listeners
  suggestions.addEventListener('click', (e) => {
    if (e.target.classList.contains('suggestion-chip')) {
      const question = e.target.getAttribute('data-question');
      userInput.value = question;
      sendMessage();
    }
  });

  // Initialize
  showRandomSuggestions();
  userInput.focus();
});
</script>

</body>
</html>