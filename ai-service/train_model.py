"""
SIAP-DPRD AI Training Script
Melatih model SVM + TF-IDF untuk klasifikasi topik dan sentimen/urgensi pengaduan.
"""

import sys
import io
sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8', errors='replace')

import json
import os
import re
import pickle
import warnings
warnings.filterwarnings('ignore')

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.svm import LinearSVC
from sklearn.pipeline import Pipeline
from sklearn.model_selection import cross_val_score
from sklearn.preprocessing import LabelEncoder
import joblib

# Try PySastrawi for stemming
try:
    from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
    factory = StemmerFactory()
    stemmer = factory.create_stemmer()
    USE_STEMMER = True
    print("✅ PySastrawi stemmer loaded")
except ImportError:
    USE_STEMMER = False
    print("⚠️ PySastrawi not found, skipping stemming")

# =====================
# PREPROCESSING
# =====================

# Indonesian stopwords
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


def preprocess_text(text):
    """Preprocessing teks bahasa Indonesia"""
    text = text.lower()
    text = re.sub(r'[^a-z\s]', ' ', text)
    text = re.sub(r'\s+', ' ', text).strip()
    
    # Remove stopwords
    words = [w for w in text.split() if w not in STOPWORDS_ID and len(w) > 2]
    
    # Stemming (if available)
    if USE_STEMMER:
        words = [stemmer.stem(w) for w in words]
    
    return ' '.join(words)


def load_data():
    """Load training data from JSON"""
    data_path = os.path.join(os.path.dirname(__file__), 'data', 'training_data.json')
    with open(data_path, 'r', encoding='utf-8') as f:
        data = json.load(f)
    
    texts = [d['teks'] for d in data]
    kategori = [d['kategori'] for d in data]
    sentimen = [d['sentimen'] for d in data]
    urgensi = [d['urgensi'] for d in data]
    
    return texts, kategori, sentimen, urgensi


def train_and_save():
    """Train models and save to disk"""
    print("\n" + "="*60)
    print("🚀 SIAP-DPRD AI Model Training")
    print("="*60)
    
    # Load data
    texts, kategori, sentimen, urgensi = load_data()
    print(f"\n📊 Total data: {len(texts)} sampel")
    print(f"   Kategori: {len(set(kategori))} kelas — {sorted(set(kategori))}")
    print(f"   Sentimen: {len(set(sentimen))} kelas — {sorted(set(sentimen))}")
    print(f"   Urgensi:  {len(set(urgensi))} kelas — {sorted(set(urgensi))}")
    
    # Preprocess
    print("\n🔧 Preprocessing teks...")
    texts_clean = [preprocess_text(t) for t in texts]
    
    # Create models directory
    models_dir = os.path.join(os.path.dirname(__file__), 'models')
    os.makedirs(models_dir, exist_ok=True)
    
    # ===== MODEL 1: Topic Classification =====
    print("\n📁 Training Model Klasifikasi Topik (SVM + TF-IDF)...")
    
    topic_vectorizer = TfidfVectorizer(
        max_features=5000,
        ngram_range=(1, 2),
        min_df=1,
        max_df=0.95,
        sublinear_tf=True
    )
    topic_clf = LinearSVC(
        C=1.0,
        class_weight='balanced',
        max_iter=10000
    )
    
    X_topic = topic_vectorizer.fit_transform(texts_clean)
    topic_clf.fit(X_topic, kategori)
    
    # Cross-validation
    scores = cross_val_score(topic_clf, X_topic, kategori, cv=min(5, len(texts_clean)), scoring='accuracy')
    print(f"   Accuracy (CV): {scores.mean():.2%} ± {scores.std():.2%}")
    
    # Save topic model
    joblib.dump(topic_vectorizer, os.path.join(models_dir, 'topic_vectorizer.pkl'))
    joblib.dump(topic_clf, os.path.join(models_dir, 'topic_model.pkl'))
    print("   ✅ Model topik disimpan")
    
    # ===== MODEL 2: Sentiment Classification =====
    print("\n😊 Training Model Sentimen (SVM + TF-IDF)...")
    
    sentiment_vectorizer = TfidfVectorizer(
        max_features=5000,
        ngram_range=(1, 2),
        min_df=1,
        max_df=0.95,
        sublinear_tf=True
    )
    sentiment_clf = LinearSVC(
        C=1.0,
        class_weight='balanced',
        max_iter=10000
    )
    
    X_sent = sentiment_vectorizer.fit_transform(texts_clean)
    sentiment_clf.fit(X_sent, sentimen)
    
    scores = cross_val_score(sentiment_clf, X_sent, sentimen, cv=min(5, len(texts_clean)), scoring='accuracy')
    print(f"   Accuracy (CV): {scores.mean():.2%} ± {scores.std():.2%}")
    
    joblib.dump(sentiment_vectorizer, os.path.join(models_dir, 'sentiment_vectorizer.pkl'))
    joblib.dump(sentiment_clf, os.path.join(models_dir, 'sentiment_model.pkl'))
    print("   ✅ Model sentimen disimpan")
    
    # ===== MODEL 3: Urgency Classification =====
    print("\n🚨 Training Model Urgensi (SVM + TF-IDF)...")
    
    urgency_vectorizer = TfidfVectorizer(
        max_features=5000,
        ngram_range=(1, 2),
        min_df=1,
        max_df=0.95,
        sublinear_tf=True
    )
    urgency_clf = LinearSVC(
        C=1.0,
        class_weight='balanced',
        max_iter=10000
    )
    
    X_urg = urgency_vectorizer.fit_transform(texts_clean)
    urgency_clf.fit(X_urg, urgensi)
    
    scores = cross_val_score(urgency_clf, X_urg, urgensi, cv=min(5, len(texts_clean)), scoring='accuracy')
    print(f"   Accuracy (CV): {scores.mean():.2%} ± {scores.std():.2%}")
    
    joblib.dump(urgency_vectorizer, os.path.join(models_dir, 'urgency_vectorizer.pkl'))
    joblib.dump(urgency_clf, os.path.join(models_dir, 'urgency_model.pkl'))
    print("   ✅ Model urgensi disimpan")
    
    # Save preprocessor for use in prediction
    joblib.dump(preprocess_text, os.path.join(models_dir, 'preprocessor.pkl'))
    
    print("\n" + "="*60)
    print("✅ SEMUA MODEL BERHASIL DITRAIN DAN DISIMPAN!")
    print(f"   Lokasi: {models_dir}")
    print("="*60 + "\n")


if __name__ == '__main__':
    train_and_save()
