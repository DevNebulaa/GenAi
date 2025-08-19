<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Personal Stylist</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      color: #333;
      margin: 0;
      padding: 20px;
      background-color: #f9f9f9;
    }
    
    #stylist-container {
      max-width: 1200px;
      margin: 0 auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    
    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 16px;
    }
    
    small {
      display: block;
      margin-top: 5px;
      color: #666;
    }
    
    .submit-button {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 12px 20px;
      font-size: 16px;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
      transition: background-color 0.3s;
    }
    
    .submit-button:hover {
      background-color: #2980b9;
    }
    
    #loading-indicator {
      text-align: center;
      margin: 20px 0;
      font-style: italic;
      color: #666;
    }
    
    .outfit-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    
    .outfit-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      overflow: hidden;
      transition: transform 0.3s ease;
      background-color: white;
    }
    
    .outfit-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .outfit-card img {
      width: 100%;
      height: 350px;
      object-fit: cover;
    }
    
    .outfit-details {
      padding: 15px;
    }
    
    .outfit-caption {
      font-weight: bold;
      margin: 0 0 10px 0;
      font-size: 18px;
    }
    
    .photo-credit {
      font-size: 12px;
      color: #666;
      margin: 0;
    }
    
    .styling-tips {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    
    .styling-tips h3 {
      margin-top: 0;
      color: #2c3e50;
    }
    
    .styling-tips ul {
      margin: 0;
      padding-left: 20px;
    }
    
    .styling-tips li {
      margin-bottom: 8px;
    }
    
    .error {
      color: #d9534f;
      font-weight: bold;
    }
    
    .view-button {
      background-color: #2ecc71;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 4px;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.3s;
    }
    
    .view-button:hover {
      background-color: #27ae60;
    }
    
    @media (max-width: 768px) {
      .outfit-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div id="stylist-container">
    <h1>AI Personal Stylist</h1>
    
    <form id="outfit-form">
      <div class="form-group">
        <label for="prompt-input">What's the occasion?</label>
        <input type="text" id="prompt-input" placeholder="e.g., job interview, wedding, casual friday, date night">
        <small>Be specific about the event or situation</small>
      </div>
      
      <div class="form-group">
        <label for="style-select">Style Preference</label>
        <select id="style-select">
          <option value="casual">Casual</option>
          <option value="formal">Formal</option>
          <option value="business">Business Professional</option>
          <option value="trendy">Trendy/Fashion-forward</option>
          <option value="bohemian">Bohemian/Artistic</option>
        </select>
      </div>
      
      <div class="form-group">
        <label for="gender-select">Fashion Category</label>
        <select id="gender-select">
          <option value="women">Women's Fashion</option>
          <option value="men">Men's Fashion</option>
          <option value="unisex">Gender-neutral Fashion</option>
        </select>
      </div>
      
      <button type="submit" class="submit-button">Find My Perfect Outfit</button>
    </form>
    
    <div id="loading-indicator" style="display: none;">
      Finding stylish outfits just for you...
    </div>
    
    <div id="results-container"></div>
  </div>
  
  <script src="chatbot.js"></script>
</body>
</html>