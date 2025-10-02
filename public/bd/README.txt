Place three JSON files here to load Bangladesh locations locally (no CDN required):

- divisions.json
- districts.json
- upazilas.json

Format: Use the same shape as https://github.com/nuhil/bangladesh-geocode
- For divisions: array of { id, name, bn_name }
- For districts: array of { id, division_id, name, bn_name }
- For upazilas: array of { id, district_id, name, bn_name }

If these files are missing, the app will automatically fallback to a public CDN.
