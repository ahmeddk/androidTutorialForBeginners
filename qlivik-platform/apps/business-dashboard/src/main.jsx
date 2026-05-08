import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import './styles.css';

function App() {
  const [health, setHealth] = useState(null);

  useEffect(() => {
    fetch('/api/health')
      .then((res) => res.json())
      .then((data) => setHealth(data))
      .catch(() => setHealth({ status: 'api_unreachable' }));
  }, []);

  return (
    <main className="main">
      <h1>Qlivik Business Dashboard</h1>
      <p>Command Center, Messaging, Appointments, Reputation, and Intelligence in one workspace.</p>

      <h2>Live API Health</h2>
      <pre>{JSON.stringify(health, null, 2)}</pre>
    </main>
  );
}

createRoot(document.getElementById('root')).render(<App />);
