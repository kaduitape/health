/**
 * Policy and disclosure pages.
 *
 * These nine documents are the trust infrastructure of a YMYL publication:
 * they state who is accountable, how claims are verified, how mistakes are
 * corrected and how the site makes money. Google's quality raters read them,
 * and so do cautious readers.
 *
 * The copy below is written as a working template — specific enough to be
 * useful, and clearly marked where a real publisher must substitute its own
 * legal and jurisdictional details before going live.
 */

const P = (s) => `<p>${s}</p>`;
const UL = (items) => `<ul>${items.map((i) => `<li>${i}</li>`).join('')}</ul>`;
const OL = (items) => `<ol>${items.map((i) => `<li>${i}</li>`).join('')}</ol>`;

module.exports = [
  /* ------------------------------------------------------ editorial ----- */
  {
    slug: 'editorial-policy',
    title: 'Editorial policy',
    updated: '2026-07-01',
    intro:
      'How we decide what to cover, who writes it, what counts as evidence, and where the line between our newsroom and our commercial partners sits.',
    sections: [
      {
        id: 'independence',
        h: 'Editorial independence',
        body:
          P('Editorial decisions at Vitalis Health are made by the editorial team alone. No advertiser, affiliate partner, sponsor or investor sees an article before publication, and none has any input into what we cover, how we score a product, or what conclusion an article reaches.') +
          P('Our commerce team negotiates affiliate arrangements after a review is published and scored. They cannot request a score change, a re-test, or the removal of a negative review. Where a commercial relationship exists, it is disclosed on the page.'),
      },
      {
        id: 'who-writes',
        h: 'Who writes for us',
        body:
          P('Health and nutrition articles are written by qualified professionals: registered dietitians, clinical pharmacists, physicians, and science journalists with formal training in nutrition or epidemiology. Every writer’s credentials, education and licence details are published on their author page.') +
          P('We do not publish anonymous health content, and we do not publish AI-generated articles. Editorial tools may assist with research triage or copy-editing, but every published sentence is written, verified and owned by a named human contributor.'),
      },
      {
        id: 'evidence',
        h: 'What counts as evidence',
        body:
          P('We grade the strength of evidence behind every health claim and label it on the page:') +
          UL([
            '<strong>Strong evidence</strong> — multiple well-conducted randomised controlled trials, or a systematic review and meta-analysis of them.',
            '<strong>Moderate evidence</strong> — consistent findings across controlled trials, with limitations in size, duration or population.',
            '<strong>Limited evidence</strong> — small trials, observational data, or inconsistent findings.',
            '<strong>Preliminary</strong> — animal, in vitro or mechanistic data only, with no human outcome data.',
          ]) +
          P('We cite primary sources. When a claim originates in a press release or a secondary article, we trace it back to the underlying study or we do not publish it.'),
      },
      {
        id: 'sources',
        h: 'Sources we rely on',
        body:
          P('Our preferred sources, in order, are: peer-reviewed primary research indexed in PubMed; systematic reviews from the Cochrane Library; guidance from the National Institutes of Health, the World Health Organization, the FDA and the EFSA; and clinical guidance from academic centres such as Harvard T.H. Chan School of Public Health and Mayo Clinic.') +
          P('We avoid sources funded by a party with a direct commercial interest in the outcome unless the funding is disclosed and the finding is independently replicated. See our <a href="scientific-sources.html">scientific sources</a> page for the full hierarchy.'),
      },
      {
        id: 'review-cycle',
        h: 'Review and update cycle',
        body:
          P('Every health article carries a published date and, where applicable, a last-updated date and a last-medically-reviewed date. Health content is re-reviewed at least every 24 months, and immediately when a major trial, regulatory action or guideline change affects its conclusions.') +
          P('When an article is substantially rewritten we say so at the top of the page rather than silently republishing it under a new date.'),
      },
      {
        id: 'ai-disclosure',
        h: 'Use of automated tools',
        body:
          P('We use automated tools for literature search, transcription, accessibility checks and code. We do not use them to generate published editorial copy, product scores or medical guidance. Any future change to this position will be disclosed here and dated.'),
      },
      {
        id: 'complaints',
        h: 'Complaints and appeals',
        body:
          P('If you believe an article is inaccurate, misleading or unfair, write to <a href="mailto:corrections@vitalishealth.com">corrections@vitalishealth.com</a>. A senior editor who was not involved in the original piece will assess the complaint and respond within five business days. Our <a href="corrections-policy.html">corrections policy</a> sets out what happens next.'),
      },
    ],
  },

  /* ------------------------------------------------ medical review ------ */
  {
    slug: 'medical-review-process',
    title: 'Medical review process',
    updated: '2026-07-01',
    intro:
      'Every health article is checked by a licensed clinician before it publishes. This is exactly what that review covers, who performs it, and what they can and cannot change.',
    sections: [
      {
        id: 'what-is-reviewed',
        h: 'What gets medically reviewed',
        body:
          P('All content that could influence a health decision goes through medical review: nutrition guidance, supplement coverage, symptom and condition explainers, product reviews and dosing information.') +
          P('Opinion columns, recipe posts and industry news are edited but not medically reviewed, and they are never labelled as though they were.'),
      },
      {
        id: 'who-reviews',
        h: 'Who performs the review',
        body:
          P('Reviews are performed by members of our medical review board: physicians, registered dietitians and clinical pharmacists holding a current, verifiable licence in the United States, United Kingdom, Canada or Australia. We verify licence status at appointment and annually thereafter.') +
          P('Reviewers are paid a fixed fee for their time. They are not paid per article approved, and payment is not contingent on the outcome of the review. <a href="experts.html">Meet the board</a>.'),
      },
      {
        id: 'what-review-covers',
        h: 'What the review covers',
        body:
          OL([
            '<strong>Accuracy.</strong> Does every clinical claim match its cited source, and is the source appropriate for the claim?',
            '<strong>Risk.</strong> Are contraindications, interactions and populations at risk stated clearly and early enough?',
            '<strong>Framing.</strong> Does the article overstate certainty, or imply a treatment effect the evidence does not support?',
            '<strong>Currency.</strong> Has the guidance been superseded by newer trials, a regulatory action or a guideline change?',
            '<strong>Safety net.</strong> Does the article direct readers to a clinician where a clinical decision is involved?',
          ]),
      },
      {
        id: 'authority',
        h: 'What a reviewer can require',
        body:
          P('A reviewer can require any change necessary for accuracy or safety, and can block publication outright. Their name only appears on a page they have approved in its final form.') +
          P('A reviewer cannot change the commercial arrangements around an article, and cannot be overruled on a clinical point by an editor or by the commerce team. Where a reviewer and a writer disagree on interpretation, the disagreement is escalated to a second reviewer and, if needed, stated in the article itself.'),
      },
      {
        id: 'conflicts',
        h: 'Conflict of interest',
        body:
          P('Reviewers declare all financial relationships with supplement, food and pharmaceutical companies annually and before each assignment. A reviewer with a relevant relationship is recused from that article, and the recusal is logged.') +
          P('Every article states the conflict-of-interest position of its author and reviewer.'),
      },
      {
        id: 'labelling',
        h: 'How reviewed content is labelled',
        body:
          P('Reviewed articles carry the reviewer’s name, credentials and the date of review at the top of the page and in the structured data we publish for search engines. If an article has not been medically reviewed, it does not carry the badge — the absence is the disclosure.'),
      },
    ],
  },

  /* ------------------------------------------------- fact checking ------ */
  {
    slug: 'fact-checking-policy',
    title: 'Fact-checking policy',
    updated: '2026-06-20',
    intro:
      'Every factual claim is verified against a primary source by an editor who did not write the article. This is how that check works in practice.',
    sections: [
      {
        id: 'process',
        h: 'The check itself',
        body:
          P('Before publication, a fact-checker works through the article claim by claim. For each one they confirm: that the cited source exists and is accessible; that it says what the article says it says; that the population, dose and endpoint in the study match the way the claim is framed; and that no stronger contradicting evidence has been omitted.') +
          P('Numbers, percentages, doses, units and effect sizes are checked against the source rather than against a secondary summary. Statistical significance is never described as clinical significance.'),
      },
      {
        id: 'standards',
        h: 'Standards we apply',
        body:
          UL([
            'A claim about a health outcome requires human data. Mechanistic plausibility is not sufficient and is labelled as preliminary.',
            'Relative risk is always accompanied by absolute risk where both are available.',
            'Study limitations that affect the conclusion are stated in the article, not just in the source.',
            'Where the evidence is contested, the article says so and represents both positions fairly.',
            'Where the honest answer is "we do not know yet", the article says that too.',
          ]),
      },
      {
        id: 'who-checks',
        h: 'Who fact-checks',
        body:
          P('Fact-checking is performed by a member of the editorial staff with research training, never by the article’s author. Their name is published on the article alongside the writer and the medical reviewer.'),
      },
      {
        id: 'post-publication',
        h: 'After publication',
        body:
          P('Reader-reported errors are triaged within two business days. Claims found to be wrong are corrected under our <a href="corrections-policy.html">corrections policy</a>, with the change logged on the page.'),
      },
    ],
  },

  /* -------------------------------------------------- corrections ------- */
  {
    slug: 'corrections-policy',
    title: 'Corrections policy',
    updated: '2026-06-20',
    intro:
      'We publish corrections openly, on the page where the error appeared, with the date and the substance of the change. We do not quietly edit and republish.',
    sections: [
      {
        id: 'report',
        h: 'How to report an error',
        body:
          P('Email <a href="mailto:corrections@vitalishealth.com">corrections@vitalishealth.com</a> with the article URL, the specific claim, and the source that contradicts it. You do not need to be a professional to report an error and we do not require you to explain who you are.') +
          P('We acknowledge every report within two business days.'),
      },
      {
        id: 'categories',
        h: 'How we classify changes',
        body:
          UL([
            '<strong>Correction.</strong> A factual error that could affect a reader’s understanding or decision. The article carries a dated correction notice permanently.',
            '<strong>Clarification.</strong> The facts were right but the wording was ambiguous. Noted on the page.',
            '<strong>Update.</strong> New evidence has changed the picture. The article is revised, re-reviewed and re-dated, with a note explaining what changed.',
            '<strong>Typographical fix.</strong> Spelling or formatting with no effect on meaning. Not logged.',
          ]),
      },
      {
        id: 'serious',
        h: 'Serious errors',
        body:
          P('Where an error could have led a reader to a harmful decision, we do four things: correct the article immediately, add a prominent notice at the top of the page, notify anyone who received the article by newsletter, and record the failure in our internal editorial review so the process gap is closed.') +
          P('In the rare case where an article cannot be salvaged, it is unpublished and replaced with an explanation at the same URL rather than deleted silently.'),
      },
      {
        id: 'record',
        h: 'Public record',
        body:
          P('Corrections remain visible for the life of the article. Since 2019 we have published 147 corrections; the log is available on request and is summarised in our annual editorial transparency report.'),
      },
    ],
  },

  /* ------------------------------------------------ affiliate disc ------ */
  {
    slug: 'affiliate-disclosure',
    title: 'Affiliate disclosure',
    updated: '2026-07-01',
    intro:
      'Some links on this site earn us a commission. Here is exactly how that works, what it does not influence, and how to verify that for yourself.',
    sections: [
      {
        id: 'plain-english',
        h: 'The short version',
        body:
          P('When you buy a product through a link on this site, the retailer may pay us a percentage of the sale. It costs you nothing extra. We earn the same commission whether we score a product 9.4 or 4.9, and we publish reviews that recommend against buying.'),
      },
      {
        id: 'how-it-works',
        h: 'How our affiliate relationships work',
        body:
          UL([
            'We buy every product we test at full retail price. We do not accept free samples for review, and PR samples that arrive unsolicited are not tested or scored.',
            'Scoring rubrics are fixed before testing starts and are identical for every product in a category.',
            'Affiliate arrangements are negotiated after a review is published and scored.',
            'The testing team is not told which products carry an affiliate arrangement.',
            'No brand can pay for placement, a higher score, a faster review or the removal of a negative one.',
          ]),
      },
      {
        id: 'labelling',
        h: 'How affiliate links are labelled',
        body:
          P('Every commercial link on this site carries <code>rel="sponsored nofollow"</code> and is disclosed in the surrounding text or in a disclosure block on the same screen. Pages that contain commercial links carry a disclosure above the first one — never buried in the footer alone.') +
          P('This satisfies the US Federal Trade Commission’s Endorsement Guides, the UK Competition and Markets Authority guidance, and the Australian Competition and Consumer Commission’s requirements for clear and prominent disclosure.'),
      },
      {
        id: 'programmes',
        h: 'Programmes we participate in',
        body:
          P('We participate in retailer and brand affiliate programmes including major online marketplaces and specialist supplement retailers. A current list is maintained in our <a href="advertising-policy.html">advertising policy</a>.'),
      },
      {
        id: 'verify',
        h: 'How to check us',
        body:
          P('Compare our scores against our published rubric, read the reviews where we recommend against purchase, and look at the lab results we publish in full. If you find a case where a commercial relationship appears to have influenced coverage, tell us at <a href="mailto:corrections@vitalishealth.com">corrections@vitalishealth.com</a> and we will investigate and publish the outcome.'),
      },
    ],
  },

  /* ------------------------------------------------ advertising --------- */
  {
    slug: 'advertising-policy',
    title: 'Advertising policy',
    updated: '2026-07-01',
    intro: 'What we will and will not accept from advertisers, and how advertising is kept structurally separate from the newsroom.',
    sections: [
      {
        id: 'separation',
        h: 'Separation of advertising and editorial',
        body:
          P('Advertising is sold by a commercial team that reports separately from the editorial team. Advertisers receive no advance notice of editorial coverage, no right of review, and no ability to request changes to any article.') +
          P('Editorial staff have no revenue targets and their compensation is not tied to commercial performance.'),
      },
      {
        id: 'what-we-accept',
        h: 'What we accept',
        body:
          P('We accept display advertising, newsletter sponsorship and affiliate arrangements. Sponsored content, where accepted, is clearly labelled “Paid content” in the same visual weight as the headline, is excluded from editorial rankings, and never carries a medical reviewer’s name.'),
      },
      {
        id: 'what-we-refuse',
        h: 'What we refuse',
        body:
          UL([
            'Advertising for products making unapproved disease-treatment or cure claims.',
            'Weight-loss products marketed with before-and-after imagery or guaranteed outcomes.',
            'Prescription-only medicines marketed direct to consumers in jurisdictions where that is prohibited.',
            'Any advertiser requesting editorial review, score influence or link placement inside editorial copy.',
            'Advertising targeted at readers under 18.',
          ]),
      },
      {
        id: 'funding',
        h: 'How we are funded',
        body:
          P('Approximately 58% of revenue comes from affiliate commissions, 27% from display advertising and 15% from newsletter sponsorship. We take no funding from supplement manufacturers, and we hold no equity in any brand we review.'),
      },
    ],
  },

  /* ---------------------------------------------- scientific sources ---- */
  {
    slug: 'scientific-sources',
    title: 'Scientific sources',
    updated: '2026-06-14',
    intro: 'The source hierarchy behind every claim we publish, and how to read our citations.',
    sections: [
      {
        id: 'hierarchy',
        h: 'Our source hierarchy',
        body:
          OL([
            '<strong>Systematic reviews and meta-analyses</strong> of randomised controlled trials — Cochrane Library, and reviews indexed in PubMed.',
            '<strong>Individual randomised controlled trials</strong>, weighted by size, duration, blinding and pre-registration.',
            '<strong>Guidance from public health authorities</strong> — NIH Office of Dietary Supplements, WHO, FDA, EFSA, NHS, Health Canada, Australian NHMRC.',
            '<strong>Large prospective cohort studies</strong>, used for association rather than causation.',
            '<strong>Clinical guidance from academic centres</strong> — Harvard T.H. Chan School of Public Health, Mayo Clinic, Cleveland Clinic.',
            '<strong>Mechanistic, animal and in vitro work</strong> — used only to explain plausibility, never to support an outcome claim.',
          ]),
      },
      {
        id: 'reading',
        h: 'How to read our citations',
        body:
          P('Every article ends with a numbered source list. Each entry names the publisher, links to the original, and carries the publication year so you can judge currency at a glance. Inline markers in the body text point to the specific source for that claim.') +
          P('Where a source sits behind a paywall we say so and link to the abstract, which is always free on PubMed.'),
      },
      {
        id: 'exclusions',
        h: 'What we do not cite',
        body:
          UL([
            'Press releases and brand-published "studies" without independent peer review.',
            'Predatory or unindexed journals.',
            'Retracted papers — we monitor Retraction Watch and update affected articles.',
            'Secondary reporting used as a stand-in for the underlying research.',
          ]),
      },
    ],
  },

  /* -------------------------------------------------- privacy ----------- */
  {
    slug: 'privacy-policy',
    title: 'Privacy policy',
    updated: '2026-07-01',
    intro:
      'What data we collect, why, how long we keep it, and the rights you have over it. This template must be reviewed by qualified counsel before publication.',
    sections: [
      {
        id: 'controller',
        h: 'Who is responsible for your data',
        body:
          P('Vitalis Health Media, Inc., 1 Harbor Street, Suite 400, Boston, MA 02210, United States, is the controller of personal data collected through this website. Our privacy contact is <a href="mailto:privacy@vitalishealth.com">privacy@vitalishealth.com</a>.'),
      },
      {
        id: 'what-we-collect',
        h: 'What we collect',
        body:
          UL([
            '<strong>Analytics data</strong> — pages viewed, approximate region, device type and referrer, collected in aggregate to understand which articles are useful.',
            '<strong>Newsletter data</strong> — the email address you give us, plus open and click data for the emails we send you.',
            '<strong>Contact form data</strong> — the name, email address and message you send us.',
            '<strong>Technical data</strong> — IP address and user agent, processed transiently for security and rate limiting.',
          ]) +
          P('We do not collect health information about you, and we do not ask you to tell us about your health conditions in order to read this site.'),
      },
      {
        id: 'legal-basis',
        h: 'Legal basis and purposes',
        body:
          P('Where the UK or EU GDPR applies, we rely on: your consent for newsletter marketing and non-essential cookies; legitimate interests for aggregate analytics, security and fraud prevention; and contract performance for services you actively request.'),
      },
      {
        id: 'sharing',
        h: 'Who we share data with',
        body:
          P('We share limited data with the processors that run this service: our hosting provider, our privacy-focused analytics provider, our email service provider and our CDN. Each is bound by a data processing agreement. We do not sell personal data, and we do not share it with advertisers for cross-site profiling.'),
      },
      {
        id: 'retention',
        h: 'How long we keep it',
        body:
          UL([
            'Newsletter subscriptions — until you unsubscribe, plus 30 days.',
            'Contact form messages — 24 months.',
            'Aggregate analytics — 26 months.',
            'Server logs — 30 days.',
          ]),
      },
      {
        id: 'rights',
        h: 'Your rights',
        body:
          P('Depending on where you live you may have the right to access, correct, delete, port or restrict the processing of your data, and to object to processing based on legitimate interests. California residents have rights under the CCPA/CPRA including the right to know and the right to delete; we do not sell or share personal information as those terms are defined.') +
          P('To exercise any right, write to <a href="mailto:privacy@vitalishealth.com">privacy@vitalishealth.com</a>. We respond within 30 days.'),
      },
      {
        id: 'transfers',
        h: 'International transfers',
        body:
          P('Data is processed in the United States and the European Union. Transfers out of the UK/EEA rely on Standard Contractual Clauses with the UK Addendum where applicable.'),
      },
      {
        id: 'children',
        h: 'Children',
        body: P('This site is not directed at children under 16 and we do not knowingly collect their personal data.'),
      },
    ],
  },

  /* -------------------------------------------------- cookies ----------- */
  {
    slug: 'cookie-policy',
    title: 'Cookie policy',
    updated: '2026-07-01',
    intro: 'The cookies and similar technologies this site uses, what each one does, and how to turn the optional ones off.',
    sections: [
      {
        id: 'categories',
        h: 'Categories we use',
        body:
          UL([
            '<strong>Strictly necessary</strong> — session integrity, security and your cookie choice itself. These cannot be switched off.',
            '<strong>Preferences</strong> — remembers your light or dark theme choice. Stored locally in your browser, never sent to us.',
            '<strong>Analytics</strong> — aggregate, IP-truncated measurement of which articles are read. Set only with your consent in the UK and EEA.',
            '<strong>Affiliate attribution</strong> — set by the retailer when you follow a product link, so a purchase can be attributed to us.',
          ]),
      },
      {
        id: 'control',
        h: 'How to control cookies',
        body:
          P('Use the consent banner to change your choice at any time, or clear cookies in your browser settings. Blocking analytics cookies does not affect any feature of this site.') +
          P('We honour Global Privacy Control signals where your browser sends them.'),
      },
      {
        id: 'third-parties',
        h: 'Third parties',
        body:
          P('Embedded video players load only after you click play, so no third-party cookie is set unless you choose to watch. Affiliate retailers set their own cookies once you leave this site; their policies govern that data.'),
      },
    ],
  },

  /* ---------------------------------------------------- terms ----------- */
  {
    slug: 'terms',
    title: 'Terms of use',
    updated: '2026-07-01',
    intro:
      'The terms on which this site is provided, including the medical disclaimer that governs all health content. Template only — have counsel review before publication.',
    sections: [
      {
        id: 'acceptance',
        h: 'Acceptance',
        body: P('By using this website you agree to these terms. If you do not agree, please do not use the site.'),
      },
      {
        id: 'medical',
        h: 'Medical disclaimer',
        body:
          P('<strong>This website does not provide medical advice.</strong> All content is published for general informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment.') +
          P('Never disregard professional medical advice or delay seeking it because of something you have read here. If you think you may have a medical emergency, call your doctor or your local emergency number immediately.') +
          P('Reliance on any information provided by this website is solely at your own risk. No physician–patient relationship is created by your use of this site.'),
      },
      {
        id: 'supplements',
        h: 'Supplements and products',
        body:
          P('Dietary supplements are not evaluated by the FDA for safety or efficacy before sale, and regulations differ in the UK, Canada and Australia. Product reviews reflect our testing of specific batches at a specific time; formulations change. Always read the label, and speak to a pharmacist or physician before combining a supplement with prescribed medication.'),
      },
      {
        id: 'ip',
        h: 'Intellectual property',
        body:
          P('All content on this site is © Vitalis Health Media, Inc. unless otherwise stated. You may quote short extracts with attribution and a link. You may not republish articles in whole, or use our content to train commercial machine-learning models, without written permission.'),
      },
      {
        id: 'liability',
        h: 'Limitation of liability',
        body:
          P('To the fullest extent permitted by law, we exclude liability for any loss arising from use of, or reliance on, this website. Nothing in these terms excludes liability for death or personal injury caused by negligence, or for fraud. Consumers retain all statutory rights.'),
      },
      {
        id: 'law',
        h: 'Governing law',
        body:
          P('These terms are governed by the laws of the Commonwealth of Massachusetts, United States, without regard to conflict of law principles. Consumers resident elsewhere retain the protection of the mandatory laws of their country of residence.'),
      },
    ],
  },
];
