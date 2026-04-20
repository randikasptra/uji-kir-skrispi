# ocr_plate.py
import sys
import easyocr
import json
import re

try:
    image_path = sys.argv[1]
    reader = easyocr.Reader(['en'], gpu=False, verbose=False)
    results = reader.readtext(image_path)

    # Gabungkan semua teks terdeteksi
    texts = [r[1].upper() for r in results]
    full_text = ' '.join(texts)

    # Bersihkan karakter non-plat
    clean = re.sub(r'[^A-Z0-9 ]', '', full_text).strip()
    clean = re.sub(r'\s+', ' ', clean)

    print(json.dumps({
        'success': True,
        'text': clean,
        'raw': texts
    }))

except Exception as e:
    print(json.dumps({
        'success': False,
        'text': '',
        'error': str(e)
    }))