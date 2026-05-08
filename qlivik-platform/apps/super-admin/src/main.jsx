import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import './styles.css';

function App() {
  const [recommendations, setRecommendations] = useState(null);

  useEffect(() => {
    fetch('/api/recommendations/demo-business-1')
      .then((res) => res.json())
      .then((data) => setRecommendations(data))
      .catch(() => setRecommendations({ cards: [] }));
  }, []);

  return (
    <main className="main">
      <h1>Qlivik Super Admin</h1>
      <p>Platform operations center for growth, unlock metrics, AI quality, and revenue health.</p>

      <h2>Sample Recommendation Cards</h2>
      <ul>
        {(recommendations?.cards || []).map((card) => (
          <li key={card.title}>
            <strong>{card.title}</strong> — {card.prediction}
          </li>
        ))}
      </ul>
    </main>
  );
}

createRoot(document.getElementById('root')).render(<App />);
