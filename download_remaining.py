import urllib.request
import json
import os
import time

dest_dir = r"D:\laragon\www\web-tugas\public\images\products"

remaining = {
    'madu-hutan.jpg': 'File:Honey (5762391032).jpg',
    'sirup-jeruk.jpg': 'File:Glass of orange juice and orange.jpg',
    'kerupuk-basah.jpg': 'File:Pempek lenjer (Indonesian fishcake).jpg',
    'kue-keminting.jpg': 'File:Kue bangkit.JPG',
}

headers = {'User-Agent': 'WeBitesSchoolProject/1.0 (student@webites.id)'}

for fname, wiki_title in remaining.items():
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
            print(f"URL not found for {wiki_title}, trying search...")
            search_url = f"https://commons.wikimedia.org/w/api.php?action=query&list=search&srsearch={urllib.parse.quote(fname.split('.')[0].replace('-', ' '))}&srnamespace=6&srlimit=1&format=json"
            sreq = urllib.request.Request(search_url, headers=headers)
            with urllib.request.urlopen(sreq) as sresp:
                sdata = json.loads(sresp.read().decode('utf-8'))
                sresults = sdata['query']['search']
                if sresults:
                    stitle = sresults[0]['title']
                    print(f"Found search result: {stitle}")
                    # get url of stitle
                    sapi_url = f"https://commons.wikimedia.org/w/api.php?action=query&titles={urllib.parse.quote(stitle)}&prop=imageinfo&iiprop=url&format=json"
                    with urllib.request.urlopen(urllib.request.Request(sapi_url, headers=headers)) as sresp2:
                        sdata2 = json.loads(sresp2.read().decode('utf-8'))
                        for sp in sdata2['query']['pages'].values():
                            if 'imageinfo' in sp:
                                simg_url = sp['imageinfo'][0]['url']
                                target_path = os.path.join(dest_dir, fname)
                                with urllib.request.urlopen(urllib.request.Request(simg_url, headers=headers)) as img_resp:
                                    with open(target_path, 'wb') as f:
                                        f.write(img_resp.read())
                                print(f"Saved from search: {fname}")
                                break
        time.sleep(1)
    except Exception as e:
        print(f"Error {fname}: {e}")
