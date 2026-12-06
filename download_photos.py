import urllib.request
import json
import os
import time

dest_dir = r"D:\laragon\www\web-tugas\public\images\products"
os.makedirs(dest_dir, exist_ok=True)

# Actual authentic Wikimedia Commons files for each product
items = {
    'amplang.jpg': 'File:Amplang from Kotabaru, South Kalimantan 2015-05-23 01.jpg',
    'amplang-kuku-macan.jpg': 'File:Amplang on a plate.JPG',
    'mandai-crispy.jpg': 'File:Oseng-oseng Mandai.JPG',
    'bingka-barandam.jpg': 'File:Bingka.jpg',
    'dodol-kandangan.jpg': 'File:Dodol Kandangan.jpg',
    'abon-ikan-haruan.jpg': 'File:Abon Garih Haruan Iwak Garih Haruan.JPG',
    'bawang-dayak.jpg': 'File:Eleutherine bulbosa.jpg',
    'kopi-liberika.jpg': 'File:Roasted coffee beans.jpg',
}

headers = {'User-Agent': 'WeBitesSchoolProject/1.0 (student@webites.id)'}

for fname, wiki_title in items.items():
    try:
        api_url = f"https://commons.wikimedia.org/w/api.php?action=query&titles={urllib.parse.quote(wiki_title)}&prop=imageinfo&iiprop=url&format=json"
        req = urllib.request.Request(api_url, headers=headers)
        with urllib.request.urlopen(req) as resp:
            data = json.loads(resp.read().decode('utf-8'))
            pages = data['query']['pages']
            img_url = None
            for p in pages.values():
                if 'imageinfo' in p and len(p['imageinfo']) > 0:
                    img_url = p['imageinfo'][0]['url']
                    break
        
        if img_url:
            target_path = os.path.join(dest_dir, fname)
            print(f"Downloading {fname} from {img_url}...")
            img_req = urllib.request.Request(img_url, headers=headers)
            with urllib.request.urlopen(img_req) as img_resp:
                with open(target_path, 'wb') as f:
                    f.write(img_resp.read())
            print(f"Saved: {fname} ({os.path.getsize(target_path)} bytes)")
        else:
            print(f"URL not found for {wiki_title}")
        time.sleep(1)
    except Exception as e:
        print(f"Error {fname}: {e}")
