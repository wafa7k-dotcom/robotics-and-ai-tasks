# arabic-voice-assistant
An Arabic voice assistant built with HTML, CSS, JavaScript, PHP, and Gemini API.

A voice-based chatbot interface built with HTML, CSS, JavaScript, and PHP, powered by the
Google Gemini API. The app listens to the user's voice in Arabic, sends the transcribed text
to a PHP backend, retrieves a response from Gemini, and reads the reply aloud.

<img width="698" height="425" alt="image" src="docs-images/image-01.png" />

Live Demo

Deployed on InfinityFree
https://wafa.ct.ws/voice-assistant%20(2)/

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, vanilla JavaScript |
| Speech-to-Text | Web Speech API (`SpeechRecognition`) |
| Text-to-Speech | Web Speech API (`SpeechSynthesisUtterance`) |
| Backend | PHP + cURL |
| AI Model | Google Gemini API (`gemini-flash-latest`) |
| Hosting | InfinityFree (free PHP hosting) |

## Project Structure

```
arabic-voice-assistant/
├── index.html          # Chat interface
├── style.css            # Styling
├── app.js               # Speech recognition, backend calls, speech synthesis
├── config.php            # Gemini API key (excluded from the repo, see Security Notes)
├── .htaccess              # Blocks direct access to config.php
└── api/
    └── chat.php            # Backend endpoint that securely calls the Gemini API
```

## How It Works

1. The user presses the microphone button. `SpeechRecognition` converts their Arabic speech
   into text directly in the browser.
2. The transcribed text is sent via `fetch()` (POST) to `api/chat.php`.
3. `chat.php` validates the request, then calls the Gemini API server-side using `cURL`,
   keeping the API key hidden from the browser.
4. The reply is returned to the frontend as JSON, displayed in the chat log, and read aloud
   using `SpeechSynthesisUtterance`.

## Issues Found and Fixed During Deployment

### 1. Path mismatch between `app.js` and the PHP backend

**Problem:** Every request failed with *"An error occurred while connecting to the server,
please try again"*.

**Cause:** `app.js` sent requests to `api/chat.php`, but the PHP file was originally named
differently and placed outside the `api/` folder, so the request resolved to a non-existent
path (HTTP 404).

**Fix:** The backend file was renamed to `chat.php` and moved into an `api/` subfolder to
match the path expected by `app.js`. The `require __DIR__ . '/../config.php';` line was also
corrected, since it depends on `chat.php` actually living inside `api/`.

### 2. Gemini API key format change (`AIza...` → `AQ.Ab8...`)

**Problem:** After fixing the path issue, requests still failed.

**Cause:** Google is transitioning Gemini API keys from the standard `AIza...` format to a
newer `AQ.Ab8...` "auth key" format. The new key type is not reliably accepted when passed as
a `?key=` query parameter.

**Fix:** The backend was updated to send the key via the official `X-goog-api-key` HTTP
header instead of the URL query string:

```php
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-goog-api-key: ' . GEMINI_API_KEY,
    ],
    // ...
]);
```

### 3. Microphone blocked on HTTP

**Problem:** The page loaded, but the microphone button did nothing except show *"I couldn't
hear you, try again"* — without the browser ever prompting for microphone permission.

**Cause:** Modern browsers (Chrome, Edge) block the `SpeechRecognition` API on any origin that
isn't served over HTTPS (except `localhost`). The site was being accessed over plain HTTP.

**Fix:** InfinityFree provides SSL by default on free subdomains. Switching the URL from
`http://` to `https://` resolved the permission block immediately.

### 4. CORB (Cross-Origin Read Blocking) error

**Problem:** The browser console showed: `Response was blocked by CORB`.

**Cause:** The hosting server was redirecting the broken PHP request (from issue #1) to an
external 403 error page. Since that error page was served from a different origin, the
browser blocked JavaScript from reading it.

**Fix:** This resolved itself once the underlying routing issue (PHP file renamed and moved
to the correct path) was fixed — there was no longer a broken request for the server to
redirect.

### 5. Interface styling not applied

**Problem:** The title and robot icon appeared unstyled, outside the chat card layout.

**Cause:** The HTML markup used class names that didn't match the CSS selectors:

```html
<!-- Incorrect -->
<div class="Voice_handler">
  <header class="Voice_handler">
```

while the stylesheet expected:

```css
.chat-container { ... }
.chat-header { ... }
```

**Fix:** The HTML class names were corrected to match the CSS:

```html
<div class="chat-container">
  <header class="chat-header">
```

### 6. Stale CSS due to browser caching

**Problem:** After updating `style.css`, the page kept showing the old, unstyled version.

**Cause:** The browser was serving a cached copy of the stylesheet.

**Fix:** A version query parameter was added to force a fresh fetch, combined with a hard
refresh:

```html
<link rel="stylesheet" href="./style.css?v=3">
<script src="./app.js?v=3"></script>
```
Then `Ctrl + Shift + R` was used to hard-refresh, and browser caching was temporarily disabled
from the Network tab in DevTools while testing.

### 7. Backend unreachable due to a blocked filename on the hosting provider

**Problem:** Even after the path and API-key fixes, some requests to the backend still failed
to reach the server at all.

**Cause:** InfinityFree automatically blocks certain filenames and paths as an anti-abuse
measure. The backend file was originally named in a way that included the word **"chat"**,
which triggered this filtering and prevented the request from reaching the PHP script.

**Fix:** The file was renamed to avoid the blocked keyword, and the path in `app.js`
(`BACKEND_URL`) was updated to match the new filename. Once the name no longer matched a
blocked pattern, the request reached the server normally.

## Final Result

After resolving the issues above, the application successfully:

- Requests and accesses the microphone
- Converts Arabic speech into text
- Displays the user's message in the chat log
- Sends the request to the PHP backend
- Communicates with the Gemini API
- Displays the AI's response
- Converts the AI's response into speech
- Renders correctly with a responsive chat interface

## How to Use

1. Open the app in Chrome or Microsoft Edge.
2. Allow microphone access when prompted.
3. Press the microphone button.
4. Speak in Arabic.
5. Wait for the AI response — it will be displayed and read aloud.

## Security Notes

- Never upload a real Gemini API key to GitHub.
- Do not include `config.php` in the repository.
- Add sensitive files to `.gitignore`.
- Revoke and replace any API key that has been exposed publicly.
- Environment variables are recommended over hardcoded keys for production projects.

## Project Status

The project has been uploaded to the server, the PHP connection issue has been fixed, and the
Arabic voice assistant is working successfully.



Set the repository to **Public** if your supervisor needs to access it, and confirm that
`config.php` and any real API key are excluded before pushing.
