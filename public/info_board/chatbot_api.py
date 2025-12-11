import json
import sys
import os
import requests

print("Content-Type: application/json\n")

DATA_FILE = os.path.join(os.path.dirname(__file__), "chatbot_data.json")
SYSTEM_DATA_URL = "http://localhost/your-app/public/info_board/get_system_data.php"

def load_knowledge_base():
    """Load the chatbot knowledge base from JSON file"""
    try:
        with open(DATA_FILE, "r", encoding="utf-8") as f:
            return json.load(f)
    except FileNotFoundError:
        return {"error": "Chatbot data file not found"}
    except json.JSONDecodeError:
        return {"error": "Invalid JSON in data file"}
    except Exception as e:
        return {"error": f"Error loading data: {str(e)}"}

def get_system_data():
    """Fetch real data from the system"""
    try:
        response = requests.get(SYSTEM_DATA_URL, timeout=5)
        if response.status_code == 200:
            return response.json()
    except:
        pass
    return None

def format_announcement(announcement):
    """Format announcement data into readable text"""
    if not announcement:
        return "No recent announcements available at the moment."
    
    title = announcement.get('title', 'Announcement')
    content = announcement.get('content', 'No content available')
    date = announcement.get('created_at', '')
    
    formatted = f"📢 **{title}**\n\n"
    formatted += f"{content}\n\n"
    if date:
        formatted += f"Posted on: {date.split(' ')[0] if ' ' in date else date}"
    
    return formatted

def format_event(event):
    """Format event data into readable text"""
    if not event:
        return "No upcoming events scheduled at the moment."
    
    title = event.get('title', 'Event')
    content = event.get('content', 'No description available')
    event_type = event.get('type', '')
    date = event.get('created_at', '')
    
    formatted = f"🎉 **{title}**\n\n"
    if event_type:
        formatted += f"Type: {event_type}\n\n"
    formatted += f"{content}\n\n"
    if date:
        formatted += f"Posted on: {date.split(' ')[0] if ' ' in date else date}"
    
    return formatted

def format_career(career):
    """Format career data into readable text"""
    if not career:
        return "No current job openings available at the moment."
    
    company = career.get('company_name', 'Company')
    company_type = career.get('company_type', '')
    industry = career.get('field_industry', '')
    message = career.get('message', 'No details available')
    date = career.get('created_at', '')
    
    formatted = f"💼 **{company}**\n\n"
    if company_type:
        formatted += f"Company Type: {company_type}\n"
    if industry:
        formatted += f"Industry: {industry}\n"
    formatted += f"\n{message}\n\n"
    if date:
        formatted += f"Posted on: {date.split(' ')[0] if ' ' in date else date}"
    
    return formatted

def format_document(document):
    """Format document data into readable text"""
    if not document:
        return "Document information not available."
    
    title = document.get('title', 'Document')
    description = document.get('description', '')
    category = document.get('category', '')
    steps = document.get('steps', 'No steps available')
    
    formatted = f"📄 **{title}** ({description})\n\n"
    if category:
        formatted += f"Category: {category}\n\n"
    formatted += f"**Steps to Request:**\n{steps}"
    
    return formatted

def find_document_by_keyword(documents, keyword):
    """Find document by keyword in title, description, or category"""
    if not documents:
        return None
    
    keyword_lower = keyword.lower()
    for doc in documents:
        title = doc.get('title', '').lower()
        description = doc.get('description', '').lower()
        category = doc.get('category', '').lower()
        
        if (keyword_lower in title or 
            keyword_lower in description or 
            keyword_lower in category or
            (keyword_lower == 'tor' and 'transcript' in title) or
            (keyword_lower == 'cog' and 'certificate of grades' in title) or
            (keyword_lower == 'ctc' and 'certified true copy' in title)):
            return doc
    
    return None

def find_best_response(message, knowledge):
    """Find the best response for the given message"""
    message = message.lower().strip()
    
    # Check for dynamic data requests first
    system_data = get_system_data()
    
    # Document requests
    document_keywords = ['document', 'certificate', 'requirements', 'cog', 'tor', 'transcript', 'ctc', 'diploma', 'good moral']
    if any(word in message for word in document_keywords):
        if system_data and system_data.get('documents'):
            documents = system_data['documents']
            found_doc = find_document_by_keyword(documents, message)
            if found_doc:
                return format_document(found_doc)
            else:
                # Return list of available documents
                doc_list = "📋 **Available Documents:**\n\n"
                for doc in documents[:5]:  # Show first 5 documents
                    title = doc.get('title', 'Document')
                    description = doc.get('description', '')
                    doc_list += f"• {title} ({description})\n"
                doc_list += "\nAsk about any specific document for detailed steps!"
                return doc_list
        else:
            return "I couldn't fetch document information at the moment. Please check the Documents section for requirements."
    
    # Event requests
    elif any(word in message for word in ['event', 'activities', 'upcoming']):
        if system_data and system_data.get('events'):
            event = system_data['events'][0] if system_data['events'] else None
            return format_event(event)
        else:
            return "I couldn't fetch events data at the moment. Please check the Events page for the latest updates."
    
    # Announcement requests
    elif any(word in message for word in ['announcement', 'news', 'update']):
        if system_data and system_data.get('announcements'):
            announcement = system_data['announcements'][0] if system_data['announcements'] else None
            return format_announcement(announcement)
        else:
            return "I couldn't fetch announcements right now. Please visit the Announcements page for the latest updates."
    
    # Career requests
    elif any(word in message for word in ['career', 'job', 'vacancy', 'hiring', 'employment']):
        if system_data and system_data.get('careers'):
            career = system_data['careers'][0] if system_data['careers'] else None
            return format_career(career)
        else:
            return "I couldn't fetch career opportunities currently. Please check the Careers page for available positions."
    
    # Check for exact matches first
    if message in knowledge:
        return knowledge[message]
    
    # Check for partial matches
    for keyword, answer in knowledge.items():
        if keyword in message:
            return answer
    
    # Default response
    return "I'm still learning. Could you please rephrase your question? You can ask me about announcements, events, careers, document requirements, or other school-related matters."

def main():
    # Load knowledge base
    knowledge = load_knowledge_base()
    
    if "error" in knowledge:
        print(json.dumps({"reply": knowledge["error"]}))
        return
    
    # Read and parse input
    try:
        input_data = sys.stdin.read().strip()
        if not input_data:
            print(json.dumps({"reply": "No input received"}))
            return
            
        data = json.loads(input_data)
        message = data.get("message", "").strip()
        
        if not message:
            print(json.dumps({"reply": "Please enter a message"}))
            return
            
    except json.JSONDecodeError:
        print(json.dumps({"reply": "Invalid JSON input"}))
        return
    except Exception as e:
        print(json.dumps({"reply": f"Error reading input: {str(e)}"}))
        return
    
    # Find and send response
    reply = find_best_response(message, knowledge)
    print(json.dumps({"reply": reply}))

if __name__ == "__main__":
    main()