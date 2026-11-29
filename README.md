# Python AI service

Run this service separately from Laravel. It performs Gemini website drafting and provides safe public-page/PDF extraction endpoints.

## Windows setup
```powershell
cd python-ai-service
py -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
copy .env.example .env
```
Edit `.env`, add Gemini key and set `SERVICE_API_KEY` to the same value used by Laravel.
```powershell
uvicorn app.main:app --reload --port 8001
```
Health check: http://127.0.0.1:8001/health
Interactive API docs: http://127.0.0.1:8001/docs

The PDF endpoint accepts a server-local path. In the combined MVP, Laravel still extracts uploaded PDFs using `smalot/pdfparser`; this avoids pretending a separate service can access Laravel's private storage automatically. The Python PDF endpoint is available for a future shared-volume/queued deployment.
