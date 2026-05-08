import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import './styles.css';

function App() {
  const [cities, setCities] = useState([]);

  useEffect(() => {
    fetch('/api/city-unlock')
      .then((res) => res.json())
      .then((data) => setCities(data))
      .catch(() => setCities([]));
  }, []);

  return (
    <main className="main">
      <h1>Qlivik Customer Platform</h1>
      <p>Search, message, book, and earn LocalCoin with no external social dependency.</p>

      <h2>City Unlock Status</h2>
      <ul>
        {cities.map((city) => (
          <li key={city.city}>
            {city.city}: {city.activeBusinesses}/{city.threshold} ({city.percent}%)
          </li>
        ))}
      </ul>
    </main>
  );
}

createRoot(document.getElementById('root')).render(<App />);
