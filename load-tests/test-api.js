const response = http.post(
    'http://submission-api.test/api/submissions',
    JSON.stringify(payload),
    {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    }
);