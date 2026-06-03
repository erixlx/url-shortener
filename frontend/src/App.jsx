import { useState } from 'react';

const API_BASE = import.meta.env.VITE_API_BASE ?? '';

export default function App() {
  const [url, setUrl]         = useState('');
  const [result, setResult]   = useState(null);
  const [error, setError]     = useState('');
  const [loading, setLoading] = useState(false);
  const [copied, setCopied]   = useState(false);

  async function handleShorten(e) {
    e.preventDefault();
    setError('');
    setResult(null);
    setCopied(false);

    const trimmed = url.trim();
    if (!trimmed) { setError('Please enter a URL.'); return; }

    setLoading(true);
    try {
      const res  = await fetch(`${API_BASE}/api/shorten.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ url: trimmed }),
      });
      const data = await res.json();
      if (!res.ok) setError(data.error ?? 'Something went wrong.');
      else setResult(data);
    } catch {
      setError('Network error — make sure the backend is running.');
    } finally {
      setLoading(false);
    }
  }

  async function handleCopy() {
    try {
      await navigator.clipboard.writeText(result.short_url);
    } catch {
      const el = document.createElement('input');
      el.value = result.short_url;
      document.body.appendChild(el);
      el.select();
      document.execCommand('copy');
      document.body.removeChild(el);
    }
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  }

  return (
    <div className="page">
      <div className="container">

        <header>
          <div className="wordmark">short<span>.me</span></div>
          <p>Paste a long URL. Get a short one.</p>
        </header>

        <form onSubmit={handleShorten} noValidate>
          <div className={`input-row ${error ? 'has-error' : ''}`}>
            <input
              type="url"
              placeholder="https://your-long-url.com/goes/here"
              value={url}
              onChange={e => { setUrl(e.target.value); setError(''); }}
              disabled={loading}
              aria-label="Long URL"
            />
            <button type="submit" disabled={loading}>
              {loading ? <span className="dot-loader"><span/><span/><span/></span> : 'Shorten'}
            </button>
          </div>
          {error && <p className="error">{error}</p>}
        </form>

        {result && (
          <div className="result">
            <div className="result-inner">
              <a href={result.short_url} target="_blank" rel="noopener noreferrer">
                {result.short_url}
              </a>
              <button className={copied ? 'copied' : ''} onClick={handleCopy}>
                {copied ? 'Copied' : 'Copy'}
              </button>
            </div>
            <p className="original">
              {result.original_url.length > 64
                ? result.original_url.slice(0, 64) + '…'
                : result.original_url}
            </p>
          </div>
        )}

      </div>
    </div>
  );
}
