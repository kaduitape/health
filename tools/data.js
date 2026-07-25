/**
 * Demo content for the static preview build.
 *
 * These records stand in for what WordPress would supply at runtime: posts,
 * reviews, contributors and taxonomy terms. Keeping them in one file means the
 * prototypes stay internally consistent — the same author appears with the
 * same credentials on the home page, the article and the expert directory.
 *
 * Nothing here is a real person, product or clinical claim; the copy is written
 * to demonstrate the editorial system, not to give health advice.
 */

const site = {
  name: 'Vitalis Health',
  tagline: 'Evidence-based health',
  description:
    'Independent, evidence-based nutrition and healthy-living journalism. Written by registered dietitians, reviewed by licensed clinicians, sourced from peer-reviewed research.',
  url: 'https://vitalishealth.com',
  twitter: '@vitalishealth',
  legalName: 'Vitalis Health Media, Inc.',
  address: {
    street: '1 Harbor Street, Suite 400',
    city: 'Boston',
    region: 'MA',
    postal: '02210',
    country: 'US',
  },
  email: 'editorial@vitalishealth.com',
  founded: '2019-03-04',
};

/** Contributors: writers and the clinical review board. */
const people = {
  'elena-marsh': {
    slug: 'elena-marsh',
    name: 'Elena Marsh',
    credentials: 'MS, RD, CSSD',
    jobTitle: 'Senior Nutrition Editor',
    avatar: 'assets/img/avatar-elena.svg',
    bio:
      'Elena is a board-certified sports dietitian who spent nine years in clinical practice before moving into health journalism. She writes about protein metabolism, micronutrient status and the gap between supplement marketing and trial data.',
    degrees: [
      'MS Nutrition Science, Tufts University Friedman School',
      'BS Dietetics, University of Washington',
    ],
    certifications: [
      'Registered Dietitian (RD), Commission on Dietetic Registration',
      'Board Certified Specialist in Sports Dietetics (CSSD)',
    ],
    license: 'CDR #R1084552',
    specialties: ['Sports nutrition', 'Protein & amino acids', 'Micronutrient status'],
    experience: 14,
    reviewer: false,
    linkedin: 'https://www.linkedin.com/in/example',
    orcid: 'https://orcid.org/0000-0002-0000-0000',
  },
  'james-oyelaran': {
    slug: 'james-oyelaran',
    name: 'James Oyelaran',
    credentials: 'MD, MPH',
    jobTitle: 'Chief Medical Reviewer · Internal Medicine',
    avatar: 'assets/img/avatar-james.svg',
    bio:
      'James is a practising internist and public health physician. He leads the medical review board and signs off every article that touches diagnosis, drug interactions or clinical risk.',
    degrees: [
      'MD, University of Edinburgh Medical School',
      'MPH Epidemiology, Johns Hopkins Bloomberg School of Public Health',
    ],
    certifications: [
      'Board Certified in Internal Medicine (ABIM)',
      'Fellow, American College of Physicians (FACP)',
    ],
    license: 'MA Medical Licence #278-4410',
    specialties: ['Internal medicine', 'Preventive cardiology', 'Drug–nutrient interactions'],
    experience: 18,
    reviewer: true,
    linkedin: 'https://www.linkedin.com/in/example',
    orcid: 'https://pubmed.ncbi.nlm.nih.gov/?term=example',
  },
  'priya-raman': {
    slug: 'priya-raman',
    name: 'Priya Raman',
    credentials: 'PharmD, BCPS',
    jobTitle: 'Medical Reviewer · Clinical Pharmacy',
    avatar: 'assets/img/avatar-priya.svg',
    bio:
      'Priya is a board-certified pharmacotherapy specialist. She reviews our supplement coverage for interaction risk, dosing accuracy and label integrity.',
    degrees: ['PharmD, University of Toronto', 'PGY-1 Pharmacy Residency, Sunnybrook Health Sciences'],
    certifications: ['Board Certified Pharmacotherapy Specialist (BCPS)'],
    license: 'OCP #892114',
    specialties: ['Supplement safety', 'Drug interactions', 'Dosing & bioavailability'],
    experience: 11,
    reviewer: true,
    linkedin: 'https://www.linkedin.com/in/example',
  },
  'sofia-lindqvist': {
    slug: 'sofia-lindqvist',
    name: 'Sofia Lindqvist',
    credentials: 'PhD',
    jobTitle: 'Research Editor · Nutritional Epidemiology',
    avatar: 'assets/img/avatar-sofia.svg',
    bio:
      'Sofia holds a doctorate in nutritional epidemiology and translates new papers into plain English. She wrote our evidence-grading framework.',
    degrees: ['PhD Nutritional Epidemiology, Karolinska Institutet'],
    certifications: ['GRADE methodology training, Cochrane'],
    specialties: ['Study design', 'Meta-analysis', 'Evidence grading'],
    experience: 9,
    reviewer: false,
    orcid: 'https://orcid.org/0000-0001-0000-0000',
  },
  'daniel-okafor': {
    slug: 'daniel-okafor',
    name: 'Daniel Okafor',
    credentials: 'MS, CSCS',
    jobTitle: 'Testing Lead · Supplements & Fitness',
    avatar: 'assets/img/avatar-daniel.svg',
    bio:
      'Daniel runs our product testing programme: sourcing at retail, blind-coding samples and commissioning third-party assays.',
    degrees: ['MS Exercise Physiology, Loughborough University'],
    certifications: ['Certified Strength and Conditioning Specialist (CSCS)'],
    specialties: ['Product testing', 'Strength training', 'Label verification'],
    experience: 10,
    reviewer: false,
  },
  'maya-chen': {
    slug: 'maya-chen',
    name: 'Maya Chen',
    credentials: 'RD, CDN',
    jobTitle: 'Staff Writer · Gut Health',
    avatar: 'assets/img/avatar-maya.svg',
    bio:
      'Maya is a registered dietitian specialising in digestive health and the low-FODMAP protocol. She covers the microbiome without the hype.',
    degrees: ['MS Clinical Nutrition, New York University'],
    certifications: ['Registered Dietitian (RD)', 'Monash FODMAP Certified'],
    specialties: ['Gut health', 'IBS management', 'Fermented foods'],
    experience: 7,
    reviewer: false,
  },
};

/** Topic taxonomy. `tint` drives the tile styling. */
const topics = [
  { slug: 'nutrition', name: 'Nutrition', icon: 'leaf', tint: '#eaf6f1', fg: '#095040', count: 412, desc: 'Whole foods, macronutrients and what the diet trials actually found.' },
  { slug: 'supplements', name: 'Supplements', icon: 'flask', tint: '#eaf1fd', fg: '#143d87', count: 268, desc: 'Independent testing, dosing and interaction risk.' },
  { slug: 'weight-loss', name: 'Weight loss', icon: 'scale', tint: '#fdf1dc', fg: '#a76a06', count: 194, desc: 'Energy balance, GLP-1 medication and sustainable change.' },
  { slug: 'gut-health', name: 'Gut health', icon: 'heart', tint: '#fbe9e7', fg: '#b3261e', count: 156, desc: 'Microbiome science, fibre and IBS management.' },
  { slug: 'sleep', name: 'Sleep', icon: 'moon-sleep', tint: '#efeafc', fg: '#5b3fc4', count: 121, desc: 'Circadian health, insomnia and sleep-aid evidence.' },
  { slug: 'longevity', name: 'Longevity', icon: 'sparkle', tint: '#eaf6f1', fg: '#0b6650', count: 98, desc: 'Ageing biology, and which interventions have human data.' },
  { slug: 'fitness', name: 'Fitness', icon: 'target', tint: '#eaf1fd', fg: '#1a4fae', count: 173, desc: 'Training, recovery and performance nutrition.' },
  { slug: 'mental-health', name: 'Mental health', icon: 'brain', tint: '#efeafc', fg: '#5b3fc4', count: 142, desc: 'Nutrition psychiatry, stress and cognition.' },
];

/**
 * Articles. `hero` and `card` reference generated SVG art.
 * `evidence` maps to the evidence-level taxonomy.
 */
const articles = [
  {
    slug: 'magnesium-glycinate-sleep-evidence',
    title: 'Does magnesium actually improve sleep? What 14 trials show',
    excerpt:
      'Magnesium is the most-recommended sleep supplement on the internet. We read every randomised trial published since 2010 — here is what holds up and what does not.',
    topic: 'sleep',
    image: 'assets/img/photo-sleep.svg',
    author: 'elena-marsh',
    reviewer: 'james-oyelaran',
    checker: 'sofia-lindqvist',
    published: '2026-06-18',
    updated: '2026-07-14',
    reviewed: '2026-07-10',
    readingTime: 11,
    evidence: 'Moderate evidence',
    featured: true,
    summary:
      'Magnesium supplementation produces a small but measurable improvement in sleep-onset latency in adults with low magnesium status or diagnosed insomnia. In people who are already replete, the effect is close to zero. Glycinate and citrate are better tolerated than oxide, which is poorly absorbed.',
    takeaways: [
      'Across 14 randomised trials, magnesium shortened time to fall asleep by an average of 12–17 minutes — but only in adults with insomnia or low baseline status.',
      'Trials in healthy, magnesium-replete adults found no significant effect on sleep quality.',
      'Magnesium oxide has roughly 4% elemental absorption; glycinate and citrate are the forms used in most positive trials.',
      'Doses above 350 mg/day of supplemental magnesium commonly cause loose stools and offer no additional sleep benefit.',
      'Magnesium can reduce absorption of certain antibiotics and thyroid medication — separate doses by at least four hours.',
    ],
    faq: [
      ['How long does magnesium take to work for sleep?', 'In the trials that found an effect, improvements appeared between two and four weeks of daily supplementation, not on the first night.'],
      ['Is magnesium glycinate better than citrate for sleep?', 'Both are well absorbed. Glycinate is gentler on the gut, which matters at higher doses; citrate has a mild laxative effect that some people find useful and others do not.'],
      ['Can I get enough magnesium from food?', 'Yes for most people. Pumpkin seeds, almonds, black beans, spinach and whole grains are dense sources. Around 45% of US adults fall below the estimated average requirement, so food-first is still the right starting point.'],
      ['Is it safe to take magnesium every night?', 'For healthy adults, supplemental doses up to 350 mg/day are within the tolerable upper intake level set by the NIH. People with reduced kidney function should not supplement without medical supervision.'],
    ],
    citations: [
      ['NIH', 'Magnesium — Fact Sheet for Health Professionals', 'https://ods.od.nih.gov/factsheets/Magnesium-HealthProfessional/', '2024'],
      ['PubMed', 'Effect of magnesium supplementation on primary insomnia in elderly: a double-blind placebo-controlled clinical trial', 'https://pubmed.ncbi.nlm.nih.gov/23853635/', '2012'],
      ['Cochrane', 'Interventions for sleep quality in adults: an overview of reviews', 'https://www.cochranelibrary.com/', '2023'],
      ['Harvard', 'Magnesium — The Nutrition Source', 'https://nutritionsource.hsph.harvard.edu/magnesium/', '2023'],
      ['Mayo Clinic', 'Magnesium supplement (oral route) — precautions and interactions', 'https://www.mayoclinic.org/', '2025'],
      ['WHO', 'Guideline: potassium and magnesium intake for adults', 'https://www.who.int/', '2022'],
    ],
    body: 'magnesium',
  },
  {
    slug: 'protein-timing-anabolic-window',
    title: 'The “anabolic window” is wider than the internet thinks',
    excerpt:
      'Thirty minutes after training or the workout is wasted? A decade of controlled feeding studies says total daily protein matters far more than the clock.',
    topic: 'fitness',
    image: 'assets/img/photo-fitness.svg',
    author: 'daniel-okafor',
    reviewer: 'james-oyelaran',
    published: '2026-07-02',
    updated: '2026-07-19',
    reviewed: '2026-07-19',
    readingTime: 9,
    evidence: 'Strong evidence',
    featured: true,
  },
  {
    slug: 'fibre-gut-microbiome-diversity',
    title: 'Fibre diversity beats fibre quantity for microbiome health',
    excerpt:
      'Thirty plant foods a week outperformed a high-dose single-fibre supplement in a controlled crossover trial. Here is how to reach that number without changing your budget.',
    topic: 'gut-health',
    image: 'assets/img/photo-gut.svg',
    author: 'maya-chen',
    reviewer: 'priya-raman',
    published: '2026-07-08',
    updated: '2026-07-21',
    reviewed: '2026-07-21',
    readingTime: 8,
    evidence: 'Moderate evidence',
    featured: true,
  },
  {
    slug: 'glp1-nutrition-muscle-loss',
    title: 'GLP-1 medications and muscle loss: what to eat while losing weight',
    excerpt:
      'Up to 40% of weight lost on GLP-1 agonists can be lean mass. Protein targets, resistance training and the monitoring your clinician should be doing.',
    topic: 'weight-loss',
    image: 'assets/img/photo-weight.svg',
    author: 'elena-marsh',
    reviewer: 'priya-raman',
    published: '2026-07-16',
    updated: '2026-07-22',
    reviewed: '2026-07-22',
    readingTime: 13,
    evidence: 'Moderate evidence',
    featured: true,
  },
  {
    slug: 'vitamin-d-winter-deficiency',
    title: 'Who actually needs a vitamin D supplement in winter?',
    excerpt: 'Latitude, skin tone and indoor work change the answer more than any other factor. A practical guide with testing thresholds.',
    topic: 'nutrition',
    image: 'assets/img/photo-nutrition.svg',
    author: 'sofia-lindqvist',
    reviewer: 'james-oyelaran',
    published: '2026-06-29',
    updated: '2026-07-11',
    readingTime: 10,
    evidence: 'Strong evidence',
  },
  {
    slug: 'creatine-cognition-evidence',
    title: 'Creatine for the brain: promising, preliminary, oversold',
    excerpt: 'Sleep-deprived adults show measurable cognitive benefits. Healthy, well-rested people mostly do not. The distinction matters.',
    topic: 'mental-health',
    image: 'assets/img/photo-mental.svg',
    author: 'sofia-lindqvist',
    reviewer: 'priya-raman',
    published: '2026-07-12',
    updated: '2026-07-20',
    readingTime: 7,
    evidence: 'Limited evidence',
  },
  {
    slug: 'mediterranean-diet-longevity',
    title: 'The Mediterranean diet at 70: what the long-term cohorts show',
    excerpt: 'Adherence scores, hard endpoints and why the pattern outperforms any single component in isolation.',
    topic: 'longevity',
    image: 'assets/img/photo-longevity.svg',
    author: 'elena-marsh',
    reviewer: 'james-oyelaran',
    published: '2026-07-05',
    updated: '2026-07-18',
    readingTime: 12,
    evidence: 'Strong evidence',
  },
  {
    slug: 'electrolytes-hydration-myths',
    title: 'You probably do not need an electrolyte packet',
    excerpt: 'Sodium losses in a one-hour workout are trivially replaced by dinner. When supplementation genuinely helps — and when it is flavoured salt.',
    topic: 'nutrition',
    image: 'assets/img/photo-hydration.svg',
    author: 'daniel-okafor',
    reviewer: 'priya-raman',
    published: '2026-06-24',
    updated: '2026-07-09',
    readingTime: 6,
    evidence: 'Moderate evidence',
  },
];

/** Research digests shown in the "Latest studies" block. */
const studies = [
  {
    slug: 'time-restricted-eating-rct-2026',
    title: 'Time-restricted eating produced no weight advantage over calorie matching in a 12-month RCT',
    excerpt: 'A 465-participant trial found the eating window mattered less than adherence to the calorie target — a useful corrective to the fasting literature.',
    source: 'JAMA Internal Medicine',
    evidence: 'Strong evidence',
    date: '2026-07-21',
    readingTime: 5,
  },
  {
    slug: 'omega3-cardiovascular-meta-2026',
    title: 'Updated meta-analysis narrows the omega-3 benefit to high-triglyceride populations',
    excerpt: '38 trials, 149,000 participants: no significant effect on major cardiovascular events in the general population.',
    source: 'Cochrane',
    evidence: 'Strong evidence',
    date: '2026-07-15',
    readingTime: 6,
  },
  {
    slug: 'ultra-processed-food-sleep',
    title: 'Higher ultra-processed food intake associated with poorer sleep quality in a 5-year cohort',
    excerpt: 'Observational only — the authors are explicit that reverse causation cannot be ruled out.',
    source: 'PubMed',
    evidence: 'Limited evidence',
    date: '2026-07-09',
    readingTime: 4,
  },
  {
    slug: 'probiotic-ibs-strain-specificity',
    title: 'Probiotic benefit in IBS is strain-specific, not species-specific',
    excerpt: 'Pooling by species hid effects that appear clearly when trials are grouped by individual strain.',
    source: 'Gastroenterology',
    evidence: 'Moderate evidence',
    date: '2026-07-02',
    readingTime: 7,
  },
  {
    slug: 'vitamin-d-fracture-prevention',
    title: 'Vitamin D alone did not reduce fracture risk in community-dwelling adults',
    excerpt: 'Calcium co-supplementation and baseline deficiency remain the key modifiers.',
    source: 'NEJM',
    evidence: 'Strong evidence',
    date: '2026-06-27',
    readingTime: 5,
  },
];

/** Product reviews. Scores are on a 0–10 scale. */
const reviews = [
  {
    slug: 'thorne-magnesium-bisglycinate-review',
    title: 'Thorne Magnesium Bisglycinate',
    productName: 'Magnesium Bisglycinate Powder',
    brand: 'Thorne',
    excerpt:
      'A clean, third-party tested glycinate powder with an honest label. Expensive per serving, and the powder format will not suit everyone.',
    topic: 'supplements',
    image: 'assets/img/product-magnesium.svg',
    author: 'daniel-okafor',
    reviewer: 'priya-raman',
    published: '2026-05-22',
    updated: '2026-07-17',
    reviewed: '2026-07-17',
    readingTime: 14,
    score: 9.1,
    price: '$42.00',
    perServing: '$0.70',
    labTested: 'NSF Certified for Sport',
    testedDays: 56,
    testers: 6,
    criteria: [
      ['Ingredient quality', 9.6],
      ['Third-party testing', 9.8],
      ['Dosing accuracy', 9.2],
      ['Tolerability', 8.9],
      ['Value for money', 7.4],
    ],
    pros: [
      'Label claim verified within 3% by independent assay',
      'True bisglycinate — not a magnesium oxide blend sold as glycinate',
      'NSF Certified for Sport, so batch-tested for contaminants',
      'No fillers, artificial sweeteners or proprietary blends',
      'Powder dissolves cleanly in water with no grit',
    ],
    cons: [
      'Roughly twice the price per serving of comparable glycinate capsules',
      'Powder format is inconvenient for travel',
      'Mild taste that some testers disliked without flavouring',
      '200 mg elemental per scoop means two scoops for the doses used in most trials',
    ],
    buyIf: [
      'You want a verified glycinate and are prepared to pay for third-party certification',
      'You are a tested athlete who needs NSF certification',
      'You have had gut trouble with citrate or oxide forms',
    ],
    avoidIf: [
      'You have reduced kidney function (speak to your clinician first)',
      'You take levothyroxine or tetracycline antibiotics and cannot separate doses',
      'You want the lowest cost per milligram — capsules are cheaper',
    ],
    methodology:
      'We bought six tubs at full retail from three retailers across two batches, blind-coded them alongside four competitor products, and sent samples to an ISO 17025 accredited laboratory for elemental magnesium assay and heavy-metal screening. Six testers used the product nightly for eight weeks and logged tolerability, taste and sleep-onset using a standardised diary.',
    faq: [
      ['Is magnesium bisglycinate the same as magnesium glycinate?', 'Yes — bisglycinate is the chemically precise name for magnesium bound to two glycine molecules. Some brands sell "magnesium glycinate" that is actually buffered with magnesium oxide; the label should state elemental magnesium from each source.'],
      ['How much elemental magnesium is in one scoop?', 'One scoop provides 200 mg of elemental magnesium. The trials showing sleep benefit typically used 320–500 mg per day, usually split across doses.'],
      ['Does this product need to be taken with food?', 'No, but taking it with food reduces the chance of loose stools at higher doses.'],
      ['Is it third-party tested?', 'Yes — it carries NSF Certified for Sport, which requires batch-level testing for identity, contaminants and banned substances.'],
    ],
    citations: [
      ['NIH', 'Magnesium — Fact Sheet for Health Professionals', 'https://ods.od.nih.gov/factsheets/Magnesium-HealthProfessional/', '2024'],
      ['FDA', 'Dietary Supplement Labeling Guide, Chapter IV: Nutrition Labeling', 'https://www.fda.gov/', '2023'],
      ['PubMed', 'Bioavailability of magnesium salts in humans: a systematic comparison', 'https://pubmed.ncbi.nlm.nih.gov/', '2019'],
      ['USP', 'Quality standards for dietary supplements', 'https://www.usp.org/', '2024'],
    ],
    alternatives: [
      { name: 'Pure Encapsulations Magnesium Glycinate', brand: 'Pure Encapsulations', score: 8.7, price: '$31.00', lab: 'Independent (unbranded)', bestFor: 'Capsule convenience', image: 'assets/img/product-capsules.svg' },
      { name: 'NOW Magnesium Bisglycinate', brand: 'NOW Foods', score: 8.2, price: '$18.50', lab: 'UL certified GMP', bestFor: 'Lowest cost per mg', image: 'assets/img/product-value.svg' },
      { name: 'Nested Naturals Luna Sleep', brand: 'Nested Naturals', score: 6.4, price: '$24.00', lab: 'Not published', bestFor: 'All-in-one sleep blend', image: 'assets/img/product-blend.svg' },
    ],
  },
  {
    slug: 'creatine-monohydrate-review',
    title: 'Best creatine monohydrate, tested',
    productName: 'Creapure Creatine Monohydrate',
    brand: 'Bulk Nutrients',
    excerpt: 'Micronised Creapure at a fair price, with an assay that matched the label almost exactly.',
    topic: 'supplements',
    image: 'assets/img/product-creatine.svg',
    author: 'daniel-okafor',
    reviewer: 'priya-raman',
    published: '2026-06-11',
    updated: '2026-07-13',
    readingTime: 12,
    score: 9.4,
    price: '$29.00',
    labTested: 'Creapure certified',
  },
  {
    slug: 'protein-powder-review',
    title: 'Whey isolate: 11 brands, one lab',
    productName: 'Grass-Fed Whey Isolate',
    brand: 'Transparent Labs',
    excerpt: 'Protein spiking is rarer than it was, but serving-size inflation is not. Three brands failed our assay.',
    topic: 'supplements',
    image: 'assets/img/product-protein.svg',
    author: 'elena-marsh',
    reviewer: 'james-oyelaran',
    published: '2026-05-30',
    updated: '2026-07-06',
    readingTime: 16,
    score: 8.8,
    price: '$59.00',
    labTested: 'Informed Sport',
  },
  {
    slug: 'omega-3-fish-oil-review',
    title: 'Fish oil, oxidation-tested',
    productName: 'Triglyceride Omega-3',
    brand: 'Nordic Naturals',
    excerpt: 'We measured peroxide value on every bottle. Two popular brands were rancid before the expiry date.',
    topic: 'supplements',
    image: 'assets/img/product-omega.svg',
    author: 'daniel-okafor',
    reviewer: 'priya-raman',
    published: '2026-04-19',
    updated: '2026-06-30',
    readingTime: 15,
    score: 8.5,
    price: '$38.00',
    labTested: 'IFOS 5-star',
  },
];

const testimonials = [
  {
    quote:
      'The only health site I have found that tells me when the evidence is weak. The “what we still don’t know” section at the end of every article changed how I read nutrition news.',
    name: 'Danielle R.',
    role: 'Reader · Portland, OR',
  },
  {
    quote:
      'I send these articles to my patients instead of writing handouts. The citations are current and the reading level is right for a general audience.',
    name: 'Dr. Marcus Feld',
    role: 'Family physician · Manchester, UK',
  },
  {
    quote:
      'Their magnesium review saved me from a product with a third of the dose on the label. The lab results were right there in the article.',
    name: 'Aroha T.',
    role: 'Reader · Brisbane, AU',
  },
];

module.exports = { site, people, topics, articles, studies, reviews, testimonials };
