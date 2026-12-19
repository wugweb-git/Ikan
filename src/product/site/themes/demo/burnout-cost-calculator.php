<?php
/**
 * Template Name: Burnout Cost Calculator
 * Template Post Type: page
 * Description: Authentic iKAN Employee Burnout Cost Calculator for India
 */

get_header(); ?>
<?php
if ( function_exists( 'ikan_maybe_render_replaced_blocks' ) && ikan_maybe_render_replaced_blocks() ) {
  get_footer();
  return;
}
?>

<main id="main-content" tabindex="-1" class="flex-1 w-full relative outline-none p-[0px]" role="main" aria-label="Page content"><div class="w-full h-full"><div class="w-full h-full" style="opacity: 1; transform: none;"><div class="ikan2-theme info-page site-page-below-nav calc-page"><section class="calc-hero" aria-labelledby=":ro:-h1"><div class="info-band__inner calc-hero__inner"><div class="calc-hero__copy"><p class="calc-eyebrow">For HR leads and founders</p><h1 class="calc-hero__title" id=":ro:-h1">Burnout cost calculator for Indian teams</h1><p class="calc-hero__lead">What is burnout costing your team each year? Pick your sector and headcount and get a figure in rupees, with the method in full.</p><div class="calc-hero__actions"><a class="info-button calc-hero__cta" href="#calculator">Work out your cost <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down" aria-hidden="true"><path d="M12 5v14"></path><path d="m19 12-7 7-7-7"></path></svg></a><a class="calc-ghost" href="#method">How it is estimated</a></div><ul class="calc-trust"><li><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-indian-rupee" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="m13 17-5-1h1a4 4 0 0 0 0-8"></path></svg> Free, no sign-up</li><li><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Runs in your browser</li><li><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open" aria-hidden="true"><path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"></path></svg> 9 named sources</li></ul></div><div class="calc-art" aria-hidden="true"><svg class="calc-art__scene" viewBox="0 0 320 300" preserveAspectRatio="xMidYMid slice"><defs><lineargradient id="grp" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color: var(--rest-soft);"></stop><stop offset="1" style="stop-color: var(--brand-amber); stop-opacity: 0.5;"></stop></lineargradient></defs><rect width="320" height="300" fill="url(#grp)"></rect><circle cx="250" cy="58" r="34" style="fill: var(--background); fill-opacity: 0.7;"></circle><circle cx="64" cy="70" r="5" style="fill: var(--brand-coral);"></circle><circle cx="98" cy="42" r="4" style="fill: var(--brand-coral); fill-opacity: 0.7;"></circle><circle cx="160" cy="170" r="92" style="fill: var(--brand-amber); fill-opacity: 0.45;"></circle><g transform="translate(160 160) scale(1.45) translate(-160 -110)"><path d="M160 48 C 196 92, 206 120, 184 156 C 176 170, 144 172, 136 156 C 120 128, 132 98, 160 48 Z" style="fill: var(--brand-amber-ink);"></path><path d="M160 104 C 174 124, 176 138, 168 152 C 162 160, 154 160, 150 152 C 144 140, 148 126, 160 104 Z" style="fill: var(--rest-soft);"></path></g><rect x="70" y="268" width="180" height="7" rx="3.5" style="fill: var(--brand-amber-ink); fill-opacity: 0.35;"></rect></svg><div class="calc-art__tags"><span class="calc-art__tag calc-art__tag--teal">Resignations</span><span class="calc-art__tag calc-art__tag--amber">Sick days</span><span class="calc-art__tag calc-art__tag--coral">Working below par</span></div><div class="calc-art__card"><span class="calc-art__label">Example · 75-person software team</span><strong>₹40 lakh</strong><span class="calc-art__sub">a year · 4.5% of payroll</span></div><div class="calc-art__stat"><span>Per employee</span><strong>₹54,000</strong></div></div></div></section><section class="calc-band calc-band--white" id="calculator" aria-labelledby=":ro:-calc-h"><div class="info-band__inner"><header class="calc-head"><p class="calc-kicker"><span class="calc-kicker__num">1</span> Your estimate</p><h2 class="calc-head__title" id=":ro:-calc-h">Work out your number</h2><p class="calc-answer">On this model, burnout costs a 75-person Indian software company about ₹40 lakh a year, 4.5% of payroll, in a scenario range of ₹20 to 70 lakh. Pick your sector and headcount to see yours.</p></header><div class="calc-layout"><div class="calc-inputs"><fieldset class="calc-fieldset"><legend class="calc-step"><span class="calc-step__num" aria-hidden="true">1</span> Your sector</legend><div class="calc-chips calc-chips--sectors"><label class="calc-chip"><input type="radio" name=":ro:-sector" value="saas" checked=""><span>SaaS / B2B software</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="fintech"><span>Fintech</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="d2c"><span>D2C / e-commerce</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="edtech"><span>Edtech / healthtech</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="agency"><span>Agency / creative</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="it-services"><span>IT services</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="bpm"><span>BPM / customer support</span></label><label class="calc-chip"><input type="radio" name=":ro:-sector" value="other"><span>Other</span></label></div></fieldset><div class="calc-field calc-field--step"><label class="calc-step" for=":ro:-n"><span class="calc-step__num" aria-hidden="true">2</span> Number of employees</label><p class="calc-help" id=":ro:-n-help">Between 5 and 1,000</p><div class="contact-field calc-number"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg><input id=":ro:-n" type="text" inputmode="numeric" pattern="[0-9]*" enterkeyhint="done" maxlength="6" autocomplete="off" aria-describedby=":ro:-n-help" value="75"></div><div class="calc-chips calc-chips--quick" role="group" aria-label="Quick headcounts"><button type="button" class="calc-quick" aria-pressed="false">25</button><button type="button" class="calc-quick" aria-pressed="false">50</button><button type="button" class="calc-quick" aria-pressed="false">100</button><button type="button" class="calc-quick" aria-pressed="false">250</button></div></div><details class="faq-item calc-disclosure"><summary><span class="calc-step"><span class="calc-step__num calc-step__num--soft" aria-hidden="true">3</span> Use your own numbers <span class="calc-optional">Optional</span></span></summary><div class="calc-disclosure__body"><p class="calc-help">These start at the defaults for saas / b2b software. Each one says how much evidence is behind it.</p><div class="calc-field"><div class="calc-label-row"><label class="calc-label" for=":ro:-ctc">Average CTC (₹ lakh a year)</label><span class="calc-badge calc-badge--judgement" title="Our assumption. Change it if you know better.">Judgement</span></div><div class="contact-field"><input id=":ro:-ctc" type="text" inputmode="decimal" autocomplete="off" placeholder="12" value=""></div></div><div class="calc-field"><div class="calc-label-row"><label class="calc-label" for=":ro:-attr">Attrition (% a year)</label><span class="calc-badge calc-badge--sourced" title="From a named study or survey.">Sourced</span></div><div class="contact-field"><input id=":ro:-attr" type="text" inputmode="decimal" autocomplete="off" placeholder="19" value=""></div></div><fieldset class="calc-fieldset calc-field"><div class="calc-label-row"><legend class="calc-label">How intense is work, most of the time?</legend><span class="calc-badge calc-badge--judgement" title="Our assumption. Change it if you know better.">Judgement</span></div><div class="calc-chips calc-chips--stress"><label class="calc-chip"><input type="radio" name=":ro:-stress" value="low"><span>Low</span></label><label class="calc-chip"><input type="radio" name=":ro:-stress" value="medium" checked=""><span>Medium</span></label><label class="calc-chip"><input type="radio" name=":ro:-stress" value="high"><span>High</span></label></div></fieldset><dl class="calc-evidence-key"><div><dt><span class="calc-badge calc-badge--sourced">Sourced</span></dt><dd>From a named study or survey.</dd></div><div><dt><span class="calc-badge calc-badge--derived">Derived</span></dt><dd>Worked out from sourced figures.</dd></div><div><dt><span class="calc-badge calc-badge--judgement">Judgement</span></dt><dd>Our assumption. Change it if you know better.</dd></div></dl></div></details></div><section class="calc-result calc-result--locked" id="calc-result-panel" aria-labelledby=":ro:-result-h"><div id="calc-result-gate" style="position:relative; z-index:10; padding: 32px 24px; text-align:center; background: rgba(255,255,255,0.96); border: 1px solid var(--border); border-radius: 20px; margin-bottom: 16px;"><p class="calc-eyebrow" style="margin-bottom:8px;">Step 2 of 2</p><h3 class="calc-result__title" style="margin:0 0 8px;">Your burnout estimate is calculated</h3><p class="calc-help" style="max-width:420px; margin:0 auto 18px;">Enter your name, work email, and company below to unlock your full rupee breakdown, scenario range, and downloadable report.</p><a href="#pilot" id="calc-unlock-jump" class="info-button no-underline" style="display:inline-flex; align-items:center; gap:8px;">Unlock your estimate <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"></path><path d="m19 12-7 7-7-7"></path></svg></a></div><div id="calc-result-blurred" style="filter: blur(8px); opacity: 0.45; pointer-events: none; user-select: none; transition: filter 0.3s ease, opacity 0.3s ease;" aria-hidden="true"><div class="calc-result__hero"><div class="calc-result__top"><h3 class="calc-result__title" id=":ro:-result-h">Your estimate</h3><span class="calc-result__tag">Example</span></div><p class="calc-figure"><span class="calc-figure__about">about</span> <span class="calc-figure__num">₹40 lakh</span> <span class="calc-figure__per">a year</span></p><p class="calc-result__caption">A 75-person software company. Change the sector or headcount to see yours.</p><div class="calc-range" aria-hidden="true"><div class="calc-range__track"><span class="calc-range__span" style="left: 27.8885%; right: calc(0%);"></span><span class="calc-range__tick" style="left: 27.8885%;"></span><span class="calc-range__tick calc-range__tick--base" style="left: 57.1191%;"></span><span class="calc-range__tick" style="left: 100%;"></span></div></div><dl class="calc-range__labels"><div><dt>Low</dt><dd>₹20 lakh</dd></div><div class="calc-range__labels-base"><dt>Base</dt><dd>₹40 lakh</dd></div><div><dt>High</dt><dd>₹70 lakh</dd></div></dl></div><div class="calc-result__body"><dl class="calc-stats"><div><dt>Share of payroll</dt><dd>4.5%</dd></div><div><dt>Per employee, a year</dt><dd>₹54,000</dd></div><div><dt>People in burnout</dt><dd>about 21 <span>of 75</span></dd></div></dl><h4 class="calc-split__title">Where it comes from</h4><div class="calc-split" aria-hidden="true"><span class="calc-split__seg calc-split__seg--turnover" style="flex-grow: 0.637727;"></span><span class="calc-split__seg calc-split__seg--presenteeism" style="flex-grow: 0.31215;"></span><span class="calc-split__seg calc-split__seg--absenteeism" style="flex-grow: 0.0501231;"></span></div><ul class="calc-split__list"><li><span class="calc-swatch calc-split__seg--turnover" aria-hidden="true"></span><span class="calc-split__label">People leaving</span><span class="calc-split__value">₹26 lakh <span class="calc-split__pct">(64%)</span></span></li><li><span class="calc-swatch calc-split__seg--presenteeism" aria-hidden="true"></span><span class="calc-split__label">Working below par</span><span class="calc-split__value">₹13 lakh <span class="calc-split__pct">(31%)</span></span></li><li><span class="calc-swatch calc-split__seg--absenteeism" aria-hidden="true"></span><span class="calc-split__label">Extra sick days</span><span class="calc-split__value">₹2 lakh <span class="calc-split__pct">(5%)</span></span></li></ul><div class="calc-result__actions"><h4 class="calc-split__title">Keep a copy</h4><div class="calc-share"><button type="button" class="calc-share__btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg> Download PDF</button><button type="button" class="calc-share__btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg> Email it</button><button type="button" class="calc-share__btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share2 lucide-share-2" aria-hidden="true"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line></svg> Share</button><button type="button" class="calc-share__btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-link2 lucide-link-2" aria-hidden="true"><path d="M9 17H7A5 5 0 0 1 7 7h2"></path><path d="M15 7h2a5 5 0 1 1 0 10h-2"></path><line x1="8" x2="16" y1="12" y2="12"></line></svg> Copy link</button></div></div><p class="calc-help">A ballpark from sector averages, not an audit of your company. The PDF and the email carry the breakdown, the inputs and the method.</p></div></div></section></div></div></section><section class="calc-band" id="calc-drivers-section" style="display:none;" aria-labelledby=":ro:-drivers-h"><div class="info-band__inner"><header class="calc-head"><p class="calc-kicker"><span class="calc-kicker__num">2</span> What drives it</p><h2 class="calc-head__title" id=":ro:-drivers-h">Where the cost comes from</h2><p class="calc-head__lead">Three costs, added up for a year. The figures follow your inputs above.</p></header><ul class="calc-drivers"><li class="calc-driver calc-driver--turnover"><span class="calc-driver__icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-minus" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="22" x2="16" y1="11" y2="11"></line></svg></span><h3 class="calc-driver__title">People leaving</h3><p class="calc-driver__value">₹26 lakh<span> 64% of the total</span></p><p class="calc-driver__note">Hiring and training replacements for people who quit because of burnout.</p></li><li class="calc-driver calc-driver--presenteeism"><span class="calc-driver__icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-battery-low" aria-hidden="true"><rect width="16" height="10" x="2" y="7" rx="2" ry="2"></rect><line x1="22" x2="22" y1="11" y2="13"></line><line x1="6" x2="6" y1="11" y2="13"></line></svg></span><h3 class="calc-driver__title">Working below par</h3><p class="calc-driver__value">₹13 lakh<span> 31% of the total</span></p><p class="calc-driver__note">People at work but not at their usual level while they are burnt out.</p></li><li class="calc-driver calc-driver--absenteeism"><span class="calc-driver__icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thermometer" aria-hidden="true"><path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"></path></svg></span><h3 class="calc-driver__title">Extra sick days</h3><p class="calc-driver__value">₹2 lakh<span> 5% of the total</span></p><p class="calc-driver__note">Paid days off taken by people in burnout, over and above the usual.</p></li></ul><div class="calc-drove"><div class="calc-drove__head"><h3 class="calc-savings__title">What drove your numbers</h3><p class="calc-help">Change any of these under “Use your own numbers” above.</p></div><dl class="calc-drove__list"><div><dt>Team size</dt><dd><span class="calc-drove__value">75 people</span><span class="calc-drove__from calc-drove__from--example">Example</span></dd></div><div><dt>Average yearly CTC</dt><dd><span class="calc-drove__value">₹12 lakh</span><span class="calc-drove__from calc-drove__from--sector">Sector default</span></dd></div><div><dt>Attrition</dt><dd><span class="calc-drove__value">19% a year</span><span class="calc-drove__from calc-drove__from--sector">Sector default</span></dd></div><div><dt>Work intensity</dt><dd><span class="calc-drove__value">Medium, 28% of people in burnout</span><span class="calc-drove__from calc-drove__from--sector">Sector default</span></dd></div><div><dt>Cost of replacing a leaver</dt><dd><span class="calc-drove__value">60% of a year's CTC</span><span class="calc-drove__from calc-drove__from--sector">Sector default</span></dd></div><div><dt>Leavers linked to burnout</dt><dd><span class="calc-drove__value">3.6 a year</span><span class="calc-drove__from calc-drove__from--modelled">Worked out</span></dd></div><div><dt>People in burnout</dt><dd><span class="calc-drove__value">about 21 of 75</span><span class="calc-drove__from calc-drove__from--modelled">Worked out</span></dd></div></dl></div><div class="calc-savings"><div class="calc-savings__head"><h3 class="calc-savings__title">If burnout fell</h3><p class="calc-help">Assumes every cost falls in proportion. Not a forecast of what any programme achieves.</p></div><ul class="calc-savings__list"><li><span class="calc-savings__pct">10% less burnout</span><strong>₹4 lakh</strong><span class="calc-savings__per">a year avoided</span></li><li><span class="calc-savings__pct">20% less burnout</span><strong>₹8 lakh</strong><span class="calc-savings__per">a year avoided</span></li><li><span class="calc-savings__pct">30% less burnout</span><strong>₹12 lakh</strong><span class="calc-savings__per">a year avoided</span></li></ul></div></div></section><div class="calc-band calc-band--tight" id="pilot"><div class="info-band__inner"><section class="calc-pilot" aria-labelledby=":ro:-pilot-h"><div class="calc-pilot__copy"><p class="calc-kicker calc-kicker--dark"><span class="calc-kicker__num">3</span> For your team</p><h2 class="calc-pilot__title" id=":ro:-pilot-h">Talk to us about a pilot</h2><p class="calc-pilot__lead">Tell us about your team and we will talk through what a pilot of iKAN would look like. Your estimate is sent with your request, so you do not have to explain it again.</p><ul class="calc-pilot__list"><li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-check" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="m9 14 2 2 4-4"></path></svg> Assessments people take privately</li><li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles" aria-hidden="true"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path><path d="M20 3v4"></path><path d="M22 5h-4"></path><path d="M4 17v2"></path><path d="M5 18H3"></path></svg> Self-paced programmes and daily habits</li><li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-messages-square" aria-hidden="true"><path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"></path><path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"></path></svg> Access to qualified professionals</li></ul><ul class="calc-pilot__contact" aria-label="Talk to us directly"><li><a href="https://wa.me/919899843330" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg> WhatsApp +91 98998 43330</a></li><li><a href="tel:+918527545503"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> Call +91 85275 45503</a></li><li><a href="mailto:support@ikanhealth.in?subject=Pilot%20enquiry"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg> support@ikanhealth.in</a></li></ul><div class="calc-pilot__art" aria-hidden="true"><img class="calc-pilot__photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/photo-1758691737182-d42aefd6dee8' ) ); ?>" alt="iKAN executive leadership pilot team discussing burnout prevention" loading="lazy" decoding="async" width="900" height="600"><div class="calc-phone"><span class="calc-phone__notch"></span><div class="app-screen"><div class="app-screen__top"><span><small>Good morning</small><strong>Today</strong></span><span class="semantic-chip app-screen__chip">Day 3</span></div><div class="app-screen__mood"><p>How are you feeling?</p><div><span>😫</span><span>😕</span><span>😐</span><span class="is-on">🙂</span><span>😄</span></div></div><div class="program-band app-screen__band"><span><span>PROGRAMME</span><strong>Unburn</strong></span><span class="mini-score app-screen__ring"><span>3</span></span></div><div class="app-screen__metrics"><div class="metric-pill"><span>Day streak</span><strong>7</strong></div><div class="metric-pill"><span>Well-being</span><strong>85%</strong></div></div></div></div></div></div><div class="calc-lead"><form class="calc-lead__form" novalidate="" aria-describedby=":ro:-lead-sum"><h3 class="calc-lead__title">Request a pilot call</h3><p class="calc-lead__summary" id=":ro:-lead-sum"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-indian-rupee" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="m13 17-5-1h1a4 4 0 0 0 0-8"></path></svg><span>Sent with your request: SaaS / B2B software, 75 people, about ₹40 lakh a year</span></p><div class="calc-lead__field"><label class="calc-lead__label" for=":ro:-lead-name">Your name</label><input id=":ro:-lead-name" name="name" type="text" autocomplete="name" autocapitalize="words" enterkeyhint="next" maxlength="120" required="" aria-required="true" value=""></div><div class="calc-lead__field"><label class="calc-lead__label" for=":ro:-lead-email">Work email</label><input id=":ro:-lead-email" name="email" type="email" inputmode="email" autocomplete="email" autocapitalize="off" spellcheck="false" enterkeyhint="next" maxlength="254" required="" aria-required="true" value=""></div><div class="calc-lead__field"><label class="calc-lead__label" for=":ro:-lead-company">Company</label><input id=":ro:-lead-company" name="company" type="text" autocomplete="organization" autocapitalize="words" enterkeyhint="next" maxlength="120" required="" aria-required="true" value=""></div><div class="calc-lead__field"><label class="calc-lead__label" for=":ro:-lead-role">Your role<span class="calc-optional calc-optional--dark">Optional</span></label><input id=":ro:-lead-role" name="role" type="text" autocomplete="organization-title" autocapitalize="words" enterkeyhint="next" maxlength="80" value=""></div><div class="calc-lead__field calc-lead__field--wide"><label class="calc-lead__label" for=":ro:-lead-note">Anything we should know? <span class="calc-optional calc-optional--dark">Optional</span></label><textarea id=":ro:-lead-note" name="note" rows="3" maxlength="600" aria-describedby=":ro:-lead-note-count"></textarea><p class="calc-lead__count" id=":ro:-lead-note-count">0 of 600 characters</p></div><label class="calc-lead__check calc-lead__field--wide"><input type="checkbox"><span>Also add me to iKAN’s newsletter.</span></label><div class="calc-hp" aria-hidden="true"><label for=":ro:-lead-website">Website</label><input id=":ro:-lead-website" name="website" tabindex="-1" autocomplete="off" value=""></div><button type="submit" class="info-button calc-pilot__cta calc-lead__submit">Request a pilot call <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></button><p class="calc-lead__privacy"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> We use these details to reply about a pilot. We reply within 24 hours. <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a></p></form></div></section></div></div><section class="calc-band calc-band--white" id="method" aria-labelledby=":ro:-method-h"><div class="info-band__inner calc-split-layout"><header class="calc-head calc-head--side"><p class="calc-kicker"><span class="calc-kicker__num">4</span> The method</p><h2 class="calc-head__title" id=":ro:-method-h">How this is estimated</h2><p class="calc-head__lead">Every input is either sourced, worked out from a source, or our stated judgement. The low figure sets every uncertain input low, and the high figure sets them all high.</p><p class="calc-reviewed"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path><path d="M8 14h.01"></path><path d="M12 14h.01"></path><path d="M16 14h.01"></path><path d="M8 18h.01"></path><path d="M12 18h.01"></path><path d="M16 18h.01"></path></svg>Last reviewed <time datetime="2026-10-28">28 Oct 2026</time></p></header><div><ol class="calc-formula"><li><span class="calc-formula__num calc-split__seg--turnover" aria-hidden="true">1</span><div><h3>People leaving</h3><p>Headcount × attrition × the burnout share of exits (20, 25 or 30%) × average pay × the cost of replacing someone.</p></div></li><li><span class="calc-formula__num calc-split__seg--absenteeism" aria-hidden="true">2</span><div><h3>Extra sick days</h3><p>The share of people in burnout (13% at low stress to 45% at high) × 1.5 to 2.5 extra sick days × a day's pay over 250 working days.</p></div></li><li><span class="calc-formula__num calc-split__seg--presenteeism" aria-hidden="true">3</span><div><h3>Working below par</h3><p>People in burnout who stay × 4, 6 or 8% of average pay, the output lost while working below their usual level.</p></div></li></ol><details class="faq-item"><summary>Scope, cross-check and our assumptions</summary><div class="calc-method"><p>Covers burnout-related attrition, absenteeism and presenteeism. Not all mental health costs, and no direct medical costs.</p><p>Deloitte India estimated in 2022 that poor mental health, which is broader than burnout, costs Indian employers about ₹1.1 lakh crore a year. That is a cross-check on the shape of the costs, not a like-for-like comparison.</p><p class="calc-help">Model v2.1. Built from a research workbook dated 28 Oct 2026, with its weaker inputs corrected and labelled.</p><h3 class="calc-split__title">Our assumptions, with no source</h3><ul class="info-list"><li><strong>Share of exits that are burnout-related: 20 / 25 / 30%.</strong> No study gives a share of all exits. Deloitte and Indeed report shares of respondents only.</li><li><strong>Extra sick days for a person in burnout: 1.5 / 2 / 2.5 a year.</strong> No India figure exists. Kept well under the 6 to 12 sick days most private employers give (S23).</li><li><strong>Output lost while working in burnout: 4 / 6 / 8% of pay.</strong> No India measurement exists. At the base this is about 6 times the sick-day cost; Deloitte India assumed 3 to 4 times (S9).</li><li><strong>Low and high widen burnout prevalence by a quarter (0.75 / 1 / 1.25).</strong> Published burnout shares vary widely with the definition used and the year surveyed. This covers that spread around the base.</li><li><strong>Low and high scale the cost of replacing a leaver by 0.6 / 1 / 1.5.</strong> Published replacement costs vary widely by role (S15). This keeps the range at 24 to 90% of a year's CTC.</li><li><strong>Average pay, and the default stress level, for each sector.</strong> No published blended average exists for 20 to 150 person startups. Change them to your own.</li><li><strong>Attrition for fintech, D2C, edtech and agencies.</strong> No current sector figures exist. Set above the 18% overall rate (S1).</li></ul></div></details><details class="faq-item"><summary>Sources (9)</summary><ol class="calc-sources"><li><p class="calc-source__title"><a href="https://www.deloitte.com/content/dam/assets-shared/legacy/docs/perspectives/2022/gx-mental-health-2022-report-noexp.pdf" target="_blank" rel="noopener noreferrer">Mental health and well-being in the workplace</a><span class="calc-tier calc-tier--a">Tier A</span></p><p class="calc-source__meta">Deloitte India, Sep 2022. Used for: prevalence at high stress, the cross-check.</p><p>Survey of 3,995 corporate employees. More than half of those with a symptom reported burnout. Poor mental health was estimated to cost Indian employers about ₹1.1 lakh crore a year, with presenteeism assumed at 3 to 4 times absenteeism.</p><p class="calc-help">Self-selected online sample, white-collar, during COVID. Measures poor mental health, which is broader than burnout. Excludes direct costs such as insurance.</p></li><li><p class="calc-source__title"><a href="https://www.freepressjournal.in/education/13-employees-report-high-burnout-as-gen-z-nearly-doubles-its-share-of-indias-workforce-to-26-study" target="_blank" rel="noopener noreferrer">Great Place To Work India study</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">GPTW India, via Free Press Journal, 2026. Used for: prevalence at low and medium stress.</p><p>About 13% of employees fall in a high-burnout category and 72% in a low one.</p><p class="calc-help">Participating employers may skew healthier. The medium share is the remainder.</p></li><li><p class="calc-source__title"><a href="https://www.wocult.com/news/india-attrition-rate-18-percent-2026-aon-survey" target="_blank" rel="noopener noreferrer">Aon Salary Increase &amp; Turnover Survey 2026-27 (press coverage)</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">Aon, via Wocult, Oct 2026. Used for: overall attrition anchor.</p><p>Overall attrition in India was 18.0% in 2026 (Aon survey of 1,200+ organisations).</p><p class="calc-help">Total attrition, voluntary and involuntary. Secondary coverage; the survey itself was not accessed.</p></li><li><p class="calc-source__title"><a href="https://www.hrkatha.com/research/attrition-in-india-inc-was-21-2-16-8-voluntary-and-3-6-involuntary-attrition/" target="_blank" rel="noopener noreferrer">EY Future of Pay report</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">EY, via HRKatha, 2023. Used for: software attrition; the voluntary share.</p><p>Overall attrition 21.2%, of which 16.8% voluntary and 3.6% involuntary. Tech sector voluntary attrition 19.1%.</p><p class="calc-help">Older, and drawn from large companies.</p></li><li><p class="calc-source__title"><a href="https://www.zeebiz.com/market-news/news-tcs-vs-infosys-q4fy26-which-it-giant-offers-stronger-visibility-for-fy27-394246" target="_blank" rel="noopener noreferrer">TCS vs Infosys Q4FY26</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">Zeebiz, 2026. Used for: it services attrition.</p><p>Infosys voluntary attrition 12.6% and TCS 13.7% (Q4 FY26, last twelve months).</p><p class="calc-help">Large listed firms. Smaller IT services companies are likely higher.</p></li><li><p class="calc-source__title"><a href="https://www.storyboard18.com/how-it-works/bpm-sector-witnesses-highest-attrition-in-voice-based-roles-report-" target="_blank" rel="noopener noreferrer">BPM sector witnesses highest attrition in voice-based roles</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">Storyboard18, 2025-26. Used for: bpm and support attrition.</p><p>Voice-based BPM roles show the highest attrition, 30 to 35%.</p><p class="calc-help">Voice roles specifically, not all support work.</p></li><li><p class="calc-source__title"><a href="https://storyboard18.com/how-it-works/over-30-of-indian-employees-quit-jobs-for-mental-health-indeed-study-82284.htm" target="_blank" rel="noopener noreferrer">Over 30% of Indian employees quit jobs for mental health: Indeed study</a><span class="calc-tier calc-tier--b">Tier B</span></p><p class="calc-source__meta">Indeed, via Storyboard18, Oct 2025. Used for: context for the burnout share of attrition.</p><p>Over 30% of employees surveyed said they had quit a job in the past year to protect their mental health.</p><p class="calc-help">A share of respondents, not a share of all exits. Not used as a number.</p></li><li><p class="calc-source__title"><a href="https://forj-astro.pages.dev/blog/cost-of-employee-turnover-india" target="_blank" rel="noopener noreferrer">Cost of employee turnover in India</a><span class="calc-tier calc-tier--c">Tier C</span></p><p class="calc-source__meta">SalaryBox (vendor), 2025. Used for: bounds on replacement cost.</p><p>Replacement cost of 40 to 60% of salary for frontline roles and 75 to 110% for mid-level roles.</p><p class="calc-help">Vendor content; attribution could not be verified. The model stays at or below the low end.</p></li><li><p class="calc-source__title"><a href="https://www.greythr.com/blog/sick-leave/" target="_blank" rel="noopener noreferrer">Sick Leave in India 2026</a><span class="calc-tier calc-tier--c">Tier C</span></p><p class="calc-source__meta">greytHR (vendor), 2026. Used for: ceiling on extra sick days.</p><p>Most Indian private employers give 6 to 12 sick days a year.</p><p class="calc-help">State figures differ between sources.</p></li></ol><p class="calc-help">Tier A is institutional or primary research, B is trade press or secondary coverage, C is vendor content.</p></details><details class="faq-item"><summary>Figures we chose not to use</summary><ul class="info-list calc-method"><li><strong>62% of startup employees report burnout.</strong> Could not be traced to the publishers it names.</li><li><strong>Burnout costs 1.5 to 2% of payroll, per Deloitte.</strong> Not in the Deloitte India report.</li><li><strong>68% of IT professionals show clinical burnout.</strong> Could not be traced to the publishers it names.</li><li><strong>Startup attrition of 50 to 80%.</strong> Old, and quoted from unnamed experts.</li></ul></details></div></div></section><section class="calc-band" aria-labelledby=":ro:-faq-h"><div class="info-band__inner calc-split-layout"><header class="calc-head calc-head--side"><h2 class="calc-head__title" id=":ro:-faq-h">Questions HR leads ask</h2><p class="calc-head__lead">Something else? Write to us from the contact page and we reply within 24 hours.</p></header><div><details class="faq-item"><summary>What does burnout cost an Indian company?</summary><p>On this model, burnout costs a 75-person Indian software company about ₹40 lakh a year, 4.5% of payroll, in a scenario range of ₹20 to 70 lakh. Sector, team size and pay move the figure a lot, which is why every input above can be changed.</p></details><details class="faq-item"><summary>How is it calculated?</summary><p>Three costs are added up. People who leave because of burnout, times what it costs to replace them. Extra sick days taken by people in burnout. And presenteeism, people at work but working below their usual level, estimated as 4 to 8% of their pay for each person in burnout who stays.</p></details><details class="faq-item"><summary>Is this an audit of my company?</summary><p>No. It is a ballpark from sector averages and stated assumptions. A real figure needs your own attrition, leave and survey data.</p></details><details class="faq-item"><summary>Why a range and not one number?</summary><p>Several inputs are judgement rather than data. The low figure sets every one of them low at once and the high figure sets every one high. It is a scenario range, not a statistical confidence interval.</p></details><details class="faq-item"><summary>What is not included?</summary><p>Direct costs such as insurance and treatment, managers’ time, effects on customers, and mental health costs that are not burnout. Leaving them out keeps the estimate on the conservative side.</p></details><details class="faq-item"><summary>Where do my numbers go?</summary><p>Nowhere. The calculation runs in your browser. We record which sector was picked and a size band such as 50 to 99 people, never the numbers you type. If you ask about a pilot, the estimate is copied into the message, and you can edit it before sending.</p></details></div></div></section><div class="calc-dock" style="display:none;" aria-hidden="true"><button type="button" class="calc-dock__figure" tabindex="-1" aria-label="Your estimate, about ₹40 lakh a year. Show the breakdown."><small>Your estimate <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-up" aria-hidden="true"><path d="m18 15-6-6-6 6"></path></svg></small><span class="calc-dock__num">about ₹40 lakh a year</span></button><button type="button" class="info-button" tabindex="-1">Request a pilot</button></div><p class="sr-only" aria-live="polite" aria-atomic="true"></p></div></div></div></main>


<script>
document.addEventListener("DOMContentLoaded", function() {
  var SECTORS = {
    "saas": { label: "SaaS / B2B software", ctcLakh: 12, attrition: 0.19, stress: "medium", replacement: 0.6 },
    "fintech": { label: "Fintech", ctcLakh: 12, attrition: 0.25, stress: "high", replacement: 0.6 },
    "d2c": { label: "D2C / e-commerce", ctcLakh: 8, attrition: 0.3, stress: "medium", replacement: 0.45 },
    "edtech": { label: "Edtech / healthtech", ctcLakh: 9, attrition: 0.3, stress: "high", replacement: 0.45 },
    "agency": { label: "Agency / creative", ctcLakh: 7, attrition: 0.33, stress: "high", replacement: 0.4 },
    "it-services": { label: "IT services", ctcLakh: 7, attrition: 0.16, stress: "medium", replacement: 0.5 },
    "bpm": { label: "BPM / customer support", ctcLakh: 4, attrition: 0.32, stress: "high", replacement: 0.4 },
    "other": { label: "Other", ctcLakh: 9, attrition: 0.18, stress: "medium", replacement: 0.5 }
  };
  var STRESS_PREVALENCE = { low: 0.13, medium: 0.28, high: 0.45 };
  var SCENARIOS = {
    low: { burnoutShare: 0.2, replScalar: 0.6, prevFactor: 0.75, sickDays: 1.5, drag: 0.04 },
    base: { burnoutShare: 0.25, replScalar: 1.0, prevFactor: 1.0, sickDays: 2.0, drag: 0.06 },
    high: { burnoutShare: 0.3, replScalar: 1.5, prevFactor: 1.25, sickDays: 2.5, drag: 0.08 }
  };
  var WORKING_DAYS = 250;

  var currentSector = "saas";
  var currentHeadcount = 75;
  var currentCtc = 12;
  var currentAttrition = 0.19;
  var currentStress = "medium";
  var currentReplacement = 0.6;

  var nInput = document.querySelector("input[id*='-n']:not([id*='-name'])");
  var ctcInput = document.querySelector("input[id*='-ctc']");
  var attrInput = document.querySelector("input[id*='-attr']");
  var quickBtns = document.querySelectorAll("button.calc-quick");
  var sectorRadios = document.querySelectorAll("input[name*='sector']");
  var stressRadios = document.querySelectorAll("input[name*='stress']");

  function formatMoney(lakh) {
    if (lakh >= 100) {
      var cr = lakh / 100;
      return "₹" + (cr >= 10 ? Math.round(cr) : cr.toFixed(1)) + " crore";
    }
    return "₹" + Math.round(lakh) + " lakh";
  }

  function compute(scKey) {
    var sc = SCENARIOS[scKey];
    var leavers = currentHeadcount * currentAttrition * sc.burnoutShare;
    var turnover = leavers * currentCtc * currentReplacement * sc.replScalar;
    var affected = currentHeadcount * STRESS_PREVALENCE[currentStress] * sc.prevFactor;
    var sick = (affected * sc.sickDays * currentCtc) / WORKING_DAYS;
    var present = Math.max(0, affected - leavers) * sc.drag * currentCtc;
    var total = turnover + sick + present;
    var payroll = currentHeadcount * currentCtc;
    return {
      total: total,
      turnover: turnover,
      sick: sick,
      present: present,
      payroll: payroll,
      share: payroll > 0 ? (total / payroll) * 100 : 0,
      perEmp: currentHeadcount > 0 ? (total * 100000) / currentHeadcount : 0,
      affected: affected
    };
  }

  function render() {
    var base = compute("base");
    var low = compute("low");
    var high = compute("high");

    var figNum = document.querySelector(".calc-figure__num");
    if (figNum) figNum.textContent = formatMoney(base.total);

    var dockNum = document.querySelector(".calc-dock__num");
    if (dockNum) dockNum.textContent = "about " + formatMoney(base.total) + " a year";

    var caption = document.querySelector(".calc-result__caption");
    if (caption) {
      var secObj = SECTORS[currentSector] || SECTORS.other;
      caption.textContent = "A " + currentHeadcount + "-person " + secObj.label.toLowerCase() + " team. Change the sector or headcount to see yours.";
    }

    var rangeDds = document.querySelectorAll(".calc-range__labels dd");
    if (rangeDds.length >= 3) {
      rangeDds[0].textContent = formatMoney(low.total);
      rangeDds[1].textContent = formatMoney(base.total);
      rangeDds[2].textContent = formatMoney(high.total);
    }

    var statsDds = document.querySelectorAll(".calc-stats dd");
    if (statsDds.length >= 3) {
      statsDds[0].textContent = base.share.toFixed(1) + "%";
      statsDds[1].textContent = "₹" + Math.round(base.perEmp).toLocaleString("en-IN");
      statsDds[2].innerHTML = "about " + Math.round(base.affected) + " <span>of " + currentHeadcount + "</span>";
    }

    // Split bars
    var tSeg = document.querySelector(".calc-split__seg--turnover");
    var pSeg = document.querySelector(".calc-split__seg--presenteeism");
    var sSeg = document.querySelector(".calc-split__seg--absenteeism");
    if (tSeg && pSeg && sSeg && base.total > 0) {
      var tGrow = base.turnover / base.total;
      var pGrow = base.present;
      var sGrow = base.sick;
      tSeg.style.flexGrow = tGrow;
      pSeg.style.flexGrow = pGrow / base.total;
      sSeg.style.flexGrow = sGrow / base.total;
    }

    var listVals = document.querySelectorAll(".calc-split__list .calc-split__value");
    if (listVals.length >= 3 && base.total > 0) {
      var tPct = Math.round((base.turnover / base.total) * 100);
      var pPct = Math.round((base.present / base.total) * 100);
      var sPct = Math.max(0, 100 - tPct - pPct);
      listVals[0].innerHTML = formatMoney(base.turnover) + " <span class='calc-split__pct'>(" + tPct + "%)</span>";
      listVals[1].innerHTML = formatMoney(base.present) + " <span class='calc-split__pct'>(" + pPct + "%)</span>";
      listVals[2].innerHTML = formatMoney(base.sick) + " <span class='calc-split__pct'>(" + sPct + "%)</span>";
    }
  }

  // Bind sector changes
  sectorRadios.forEach(function(r) {
    r.addEventListener("change", function() {
      if (this.checked) {
        currentSector = this.value;
        var s = SECTORS[currentSector] || SECTORS.other;
        currentCtc = s.ctcLakh;
        currentAttrition = s.attrition;
        currentStress = s.stress;
        currentReplacement = s.replacement;

        if (ctcInput) ctcInput.placeholder = String(currentCtc);
        if (attrInput) attrInput.placeholder = String(Math.round(currentAttrition * 100));

        stressRadios.forEach(function(sr) {
          sr.checked = (sr.value === currentStress);
        });

        render();
      }
    });
  });

  // Bind quick buttons
  quickBtns.forEach(function(btn) {
    btn.addEventListener("click", function() {
      var val = parseInt(this.textContent.trim(), 10);
      if (!isNaN(val) && val > 0) {
        currentHeadcount = val;
        if (nInput) nInput.value = String(val);
        quickBtns.forEach(function(b) { b.setAttribute("aria-pressed", "false"); });
        btn.setAttribute("aria-pressed", "true");
        render();
      }
    });
  });

  // Bind headcount input
  if (nInput) {
    nInput.addEventListener("input", function() {
      var val = parseInt(this.value.replace(/[^0-9]/g, ""), 10);
      if (!isNaN(val) && val >= 5) {
        currentHeadcount = Math.min(val, 1000);
        quickBtns.forEach(function(b) {
          b.setAttribute("aria-pressed", parseInt(b.textContent.trim(), 10) === currentHeadcount ? "true" : "false");
        });
        render();
      }
    });
  }

  // Bind stress radios
  stressRadios.forEach(function(sr) {
    sr.addEventListener("change", function() {
      if (this.checked) {
        currentStress = this.value;
        render();
      }
    });
  });

  // Bind pilot lead form submission
  var leadForm = document.querySelector(".calc-lead__form");
  if (leadForm) {
    var errBanner = document.createElement("div");
    errBanner.className = "p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium mt-2";
    errBanner.setAttribute("role", "alert");
    errBanner.style.display = "none";
    leadForm.appendChild(errBanner);

    function showLeadErr(msg) {
      errBanner.textContent = msg;
      errBanner.style.display = "block";
    }

    var unlockJump = document.getElementById("calc-unlock-jump");
    if (unlockJump) {
      unlockJump.addEventListener("click", function(ev) {
        ev.preventDefault();
        var pilotEl = document.getElementById("pilot");
        if (pilotEl) pilotEl.scrollIntoView({ behavior: "smooth" });
        var nm = leadForm.querySelector("input[name='name']");
        if (nm) setTimeout(function() { nm.focus(); }, 350);
      });
    }

    function unlockResults() {
      var gate = document.getElementById("calc-result-gate");
      var blurred = document.getElementById("calc-result-blurred");
      var drivers = document.getElementById("calc-drivers-section");
      var dock = document.querySelector(".calc-dock");
      if (gate) gate.style.display = "none";
      if (blurred) {
        blurred.style.filter = "none";
        blurred.style.opacity = "1";
        blurred.style.pointerEvents = "auto";
        blurred.style.userSelect = "auto";
        blurred.removeAttribute("aria-hidden");
      }
      if (drivers) drivers.style.display = "block";
      if (dock) dock.style.display = "";
    }

    leadForm.addEventListener("submit", function(e) {
      e.preventDefault();
      errBanner.style.display = "none";
      var submitBtn = leadForm.querySelector("button[type='submit']");
      var nameInput = leadForm.querySelector("input[name='name']");
      var emailInput = leadForm.querySelector("input[name='email']");
      var companyInput = leadForm.querySelector("input[name='company']");
      var roleInput = leadForm.querySelector("input[name='role']");
      var noteInput = leadForm.querySelector("textarea[name='note']");

      var nameVal = nameInput ? nameInput.value.trim() : "";
      var emailVal = emailInput ? emailInput.value.trim() : "";
      var companyVal = companyInput ? companyInput.value.trim() : "";
      if (nameVal.length < 2) {
        showLeadErr("Please enter your full name.");
        if (nameInput) nameInput.focus();
        return;
      }
      if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        showLeadErr("Please enter a valid work email.");
        if (emailInput) emailInput.focus();
        return;
      }
      if (companyVal.length < 2) {
        showLeadErr("Please enter your company name.");
        if (companyInput) companyInput.focus();
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = "Unlocking...";
      }

      var baseCalc = compute("base");
      var figNum = document.querySelector(".calc-figure__num");
      var costText = figNum ? figNum.textContent : formatMoney(baseCalc.total);
      var lostDaysText = String(Math.round(baseCalc.affected * SCENARIOS.base.sickDays));
      var fd = new FormData();
      fd.append("action", "ikan_submit_burnout_lead");
      fd.append("nonce", window.ikanAjax ? window.ikanAjax.nonce : "");
      fd.append("name", nameVal);
      fd.append("email", emailVal);
      fd.append("company", companyVal);
      fd.append("role", roleInput ? roleInput.value.trim() : "");
      fd.append("note", noteInput ? noteInput.value.trim() : "");
      fd.append("calculated_cost", costText);
      fd.append("lost_days", lostDaysText);
      fd.append("sector", currentSector);
      fd.append("team_size", currentHeadcount);

      fetch("<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>", {
        method: "POST",
        body: fd
      })
      .then(function(res) {
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.json();
      })
      .then(function(data) {
        if (data && data.success) {
          unlockResults();
          var leadContainer = document.querySelector(".calc-lead");
          if (leadContainer) {
            leadContainer.innerHTML = "<div class='bg-emerald-50 border border-emerald-200 text-emerald-900 p-8 rounded-2xl text-center space-y-4 my-4' role='status'><svg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='#059669' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='mx-auto'><path d='M22 11.08V12a10 10 0 1 1-5.93-9.14'></path><polyline points='22 4 12 14.01 9 11.01'></polyline></svg><h3 class='text-2xl font-bold'>Estimate Unlocked!</h3><p class='text-base'>" + (data.data && data.data.message ? data.data.message : "Your estimate is unlocked above. We reply within 24 hours.") + "</p><a href='#calculator' class='info-button no-underline inline-flex items-center gap-2'>View your unlocked estimate &uarr;</a></div>";
          }
          var resPanel = document.getElementById("calc-result-panel");
          if (resPanel) resPanel.scrollIntoView({ behavior: "smooth" });
        } else {
          showLeadErr(data && data.data && data.data.message ? data.data.message : "Failed to send. Please try again.");
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = "Request a pilot call";
          }
        }
      })
      .catch(function(err) {
        showLeadErr("Network error. Please try again or email support@ikanhealth.in.");
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = "Request a pilot call";
        }
      });
    });
  }

  render();
});
</script>

<script type="module" crossorigin src="<?php echo esc_url( get_vite_entry_script() ); ?>"></script>

<?php
if ( function_exists( 'ikan_maybe_render_appended_blocks' ) ) {
  ikan_maybe_render_appended_blocks();
}
get_footer(); ?>
