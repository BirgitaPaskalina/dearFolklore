import urllib.request, json
url = 'https://wilayah.id/api/provinces.json'
resp = urllib.request.urlopen(url)
text = resp.read().decode('utf-8')
data = json.loads(text)
print(type(data).__name__)
print(json.dumps(data[:5], indent=2, ensure_ascii=False))
