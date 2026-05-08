import express from 'express';
import cors from 'cors';

const app = express();
const port = process.env.PORT || 4100;

app.use(cors());
app.use(express.json());

const cityUnlock = [
  { city: 'Austin', activeBusinesses: 6, threshold: 15 },
  { city: 'Dallas', activeBusinesses: 12, threshold: 15 },
  { city: 'Miami', activeBusinesses: 15, threshold: 15 }
];

app.get('/api/health', (_req, res) => {
  res.json({
    platform: 'qlivik',
    status: 'ok',
    utcTimestamp: new Date().toISOString(),
    services: {
      api: 'up',
      aiEngine: 'configurable',
      payments: 'stripe-usd'
    }
  });
});

app.get('/api/city-unlock', (_req, res) => {
  res.json(
    cityUnlock.map((entry) => ({
      ...entry,
      percent: Math.min(100, Math.round((entry.activeBusinesses / entry.threshold) * 100)),
      unlocked: entry.activeBusinesses >= entry.threshold
    }))
  );
});

app.get('/api/recommendations/:businessId', (req, res) => {
  const { businessId } = req.params;
  res.json({
    businessId,
    generatedAt: new Date().toISOString(),
    cards: [
      {
        title: 'Reduce response time to under 1 hour',
        data: '32% of inbound messages arrived after hours this week',
        prediction: '+11% booking conversion',
        action: 'Enable after-hours AI auto-reply and morning priority queue'
      },
      {
        title: 'Promote top-demand service package',
        data: 'Hair + beard combo requested 18 times in chat without direct SKU',
        prediction: '+$1,450 monthly revenue',
        action: 'Add bundled service and run a 7-day promoted offer'
      }
    ]
  });
});

app.listen(port, () => {
  console.log(`Qlivik API listening on http://localhost:${port}`);
});
