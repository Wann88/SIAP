"""
SIAP-DPRD Flask AI API Server
Provides classification endpoints for topic, sentiment, and urgency prediction.
"""

import sys
import io
sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8', errors='replace')

import os
import re
import joblib
import numpy as np
from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

# =====================
# LOAD MODELS
# =====================
MODELS_DIR = os.path.join(os.path.dirname(__file__), 'models')

# Indonesian stopwords (same as training)
STOPWORDS_ID = set([
    'yang', 'dan', 'di', 'ke', 'dari', 'ini', 'itu', 'dengan', 'untuk',
    'pada', 'adalah', 'juga', 'tidak', 'sudah', 'akan', 'ada', 'atau',
    'oleh', 'kami', 'kita', 'saya', 'mereka', 'sangat', 'banyak', 'lebih',
    'hanya', 'belum', 'masih', 'bisa', 'karena', 'agar', 'supaya',
    'tersebut', 'telah', 'sedang', 'sering', 'lagi', 'pun', 'bahwa',
    'yaitu', 'apa', 'mengapa', 'bagaimana', 'kapan', 'siapa',
    'suatu', 'sebuah', 'para', 'antara', 'melalui', 'tentang',
    'seperti', 'namun', 'tetapi', 'tapi', 'saat', 'ketika',
    'nya', 'lah', 'kah', 'pun', 'maka', 'jika', 'kalau',
    'dll', 'dsb', 'dst', 'dkk', 'sbb', 'yg', 'dgn', 'utk',
    'atas', 'bawah', 'depan', 'belakang', 'dalam', 'luar',
    'mohon', 'tolong', 'harap', 'perlu', 'butuh'
])

# Try loading stemmer
try:
    from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
    factory = StemmerFactory()
    stemmer = factory.create_stemmer()
    USE_STEMMER = True
except ImportError:
    USE_STEMMER = False


def preprocess_text(text):
    """Preprocessing teks bahasa Indonesia"""
    text = text.lower()
    text = re.sub(r'[^a-z\s]', ' ', text)
    text = re.sub(r'\s+', ' ', text).strip()
    words = [w for w in text.split() if w not in STOPWORDS_ID and len(w) > 2]
    if USE_STEMMER:
        words = [stemmer.stem(w) for w in words]
    return ' '.join(words)


def load_models():
    """Load all trained models"""
    models = {}
    try:
        models['topic_vectorizer'] = joblib.load(os.path.join(MODELS_DIR, 'topic_vectorizer.pkl'))
        models['topic_model'] = joblib.load(os.path.join(MODELS_DIR, 'topic_model.pkl'))
        models['sentiment_vectorizer'] = joblib.load(os.path.join(MODELS_DIR, 'sentiment_vectorizer.pkl'))
        models['sentiment_model'] = joblib.load(os.path.join(MODELS_DIR, 'sentiment_model.pkl'))
        models['urgency_vectorizer'] = joblib.load(os.path.join(MODELS_DIR, 'urgency_vectorizer.pkl'))
        models['urgency_model'] = joblib.load(os.path.join(MODELS_DIR, 'urgency_model.pkl'))
        print("✅ All models loaded successfully")
    except FileNotFoundError as e:
        print(f"❌ Model not found: {e}")
        print("   Run 'python train_model.py' first!")
    return models


models = load_models()


# =====================
# API ENDPOINTS
# =====================

@app.route('/api/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    model_status = {
        'topic': 'topic_model' in models,
        'sentiment': 'sentiment_model' in models,
        'urgency': 'urgency_model' in models,
    }
    return jsonify({
        'status': 'ok',
        'service': 'SIAP-DPRD AI Classification',
        'models_loaded': model_status,
        'stemmer': USE_STEMMER
    })


@app.route('/api/classify', methods=['POST'])
def classify():
    """
    Klasifikasi teks pengaduan.
    
    Request JSON:
    {
        "teks": "Jalan rusak di depan rumah saya..."
    }
    
    Response JSON:
    {
        "kategori": "Infrastruktur",
        "confidence": 0.87,
        "sentimen": "Negatif",
        "urgensi": "Perlu Perhatian"
    }
    """
    data = request.get_json()
    
    if not data or 'teks' not in data:
        return jsonify({'error': 'Field "teks" diperlukan'}), 400
    
    teks = data['teks'].strip()
    if not teks:
        return jsonify({'error': 'Teks tidak boleh kosong'}), 400
    
    if not models:
        return jsonify({'error': 'Model belum dimuat. Jalankan train_model.py terlebih dahulu.'}), 503
    
    # Preprocess
    teks_clean = preprocess_text(teks)
    
    try:
        # Topic prediction
        X_topic = models['topic_vectorizer'].transform([teks_clean])
        kategori = models['topic_model'].predict(X_topic)[0]
        
        # Confidence using decision function
        decision_values = models['topic_model'].decision_function(X_topic)
        if len(decision_values.shape) == 1:
            # Binary classification
            confidence = float(1 / (1 + np.exp(-abs(decision_values[0]))))
        else:
            # Multi-class: use softmax-like approach
            exp_values = np.exp(decision_values[0] - np.max(decision_values[0]))
            probabilities = exp_values / exp_values.sum()
            confidence = float(np.max(probabilities))
        
        # Sentiment prediction
        X_sent = models['sentiment_vectorizer'].transform([teks_clean])
        sentimen = models['sentiment_model'].predict(X_sent)[0]
        
        # Urgency prediction
        X_urg = models['urgency_vectorizer'].transform([teks_clean])
        urgensi = models['urgency_model'].predict(X_urg)[0]
        
        result = {
            'kategori': kategori,
            'confidence': round(confidence, 4),
            'sentimen': sentimen,
            'urgensi': urgensi,
            'teks_preprocessed': teks_clean
        }
        
        return jsonify(result)
    
    except Exception as e:
        return jsonify({'error': f'Prediction error: {str(e)}'}), 500


@app.route('/api/classify/batch', methods=['POST'])
def classify_batch():
    """Klasifikasi batch (untuk multiple teks sekaligus)"""
    data = request.get_json()
    
    if not data or 'items' not in data:
        return jsonify({'error': 'Field "items" diperlukan (array of teks)'}), 400
    
    results = []
    for item in data['items']:
        teks = item.get('teks', '').strip()
        if not teks:
            results.append({'error': 'Teks kosong'})
            continue
        
        teks_clean = preprocess_text(teks)
        
        try:
            X_topic = models['topic_vectorizer'].transform([teks_clean])
            kategori = models['topic_model'].predict(X_topic)[0]
            
            decision_values = models['topic_model'].decision_function(X_topic)
            if len(decision_values.shape) == 1:
                confidence = float(1 / (1 + np.exp(-abs(decision_values[0]))))
            else:
                exp_values = np.exp(decision_values[0] - np.max(decision_values[0]))
                probabilities = exp_values / exp_values.sum()
                confidence = float(np.max(probabilities))
            
            X_sent = models['sentiment_vectorizer'].transform([teks_clean])
            sentimen = models['sentiment_model'].predict(X_sent)[0]
            
            X_urg = models['urgency_vectorizer'].transform([teks_clean])
            urgensi = models['urgency_model'].predict(X_urg)[0]
            
            results.append({
                'kategori': kategori,
                'confidence': round(confidence, 4),
                'sentimen': sentimen,
                'urgensi': urgensi
            })
        except Exception as e:
            results.append({'error': str(e)})
    
    return jsonify({'results': results})


if __name__ == '__main__':
    print("\n🚀 Starting SIAP-DPRD AI API Server...")
    print("   Endpoint: http://127.0.0.1:5000/api/classify")
    print("   Health:   http://127.0.0.1:5000/api/health\n")
    app.run(host='0.0.0.0', port=5000, debug=True)
