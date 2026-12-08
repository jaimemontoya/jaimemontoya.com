<?php
  require("home.php");
  $index = new HomePage();
  $index->content .= "
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Mission</h2>
<p>To outperform index ETFs (QQQ, SPY, DIA) through a live, real-money portfolio experiment with individual stocks.</p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Vision</h2>
<p>To demonstrate that disciplined individual stock selection can beat passive indexing over a lifetime.</p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Goals</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li style=\"margin-bottom: 0.4rem;\">Achieve long-term wealth growth by building a high-conviction portfolio of the world's top 10 companies by market capitalization in an effort to outperform passive index funds.</li>
  <li style=\"margin-bottom: 0.4rem;\"><strong>Portfolio &amp; Milestones:</strong> Build a high-conviction portfolio by dynamically selecting and weighting 1 to 10 companies from the current global top 10 by market cap on each deployment, aiming to outperform passive index funds and fund major life milestones—such as paying off a house mortgage or financing future personal goals—through perpetual investment cycles.</li>
  <li><strong>Transparency:</strong> Maintain open, real-money tracking across all market environments.</li>
</ul>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Objectives</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li><strong>Performance &amp; Sizing:</strong> Outperform QQQ, SPY, and DIA annualized XIRR and total ROI over multi-year milestone horizons by investing surplus savings (beyond a 1-month salary cash buffer) in $4,000+ batched tranches into 1 to 10 current top-10 leaders per purchase.</li>
  <li><strong>Risk &amp; Operations:</strong> Prevent panic selling, prune sluggish ex-top-10 holdings at or above breakeven, harvest partial profits on winners, hold underwater leaders until recovery, and publish daily updates post-market close.</li>
</ul>
<section id=\"about-jaime-montoya\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">About Jaime Montoya</h2>
  <p>
    I am a <strong>Fulbright alumnus</strong>, holder of a
    <strong>Master's in Information Sciences and Technologies</strong> from the
    <strong>Rochester Institute of Technology (RIT)</strong>, and a
    <strong>Data Analyst and Data Engineer</strong> specializing in ETL
    integrations at <strong>TEAM International Services Inc.</strong>
    (headquartered in Lake Mary, Florida), based in San Salvador, El Salvador.
  </p>
  <p>
    My academic and professional background is built on collecting, structuring,
    and analyzing complex data—a discipline I bring directly to my personal
    investing. <strong>jaimemontoya.com</strong> is my public, data-driven
    experiment to test whether disciplined, high-conviction individual stock
    picking can outperform passive index funds (QQQ, SPY, and DIA) over a
    lifetime. Every long-term investment, cash flow, and benchmark comparison on
    this site is tracked transparently—through both gains and drawdowns—to keep
    my decisions accountable to the numbers rather than emotion. You can learn
    more about my background on my <a href=\"/about/\">About page</a>.
  </p>
  <p>
    <em
      >Disclaimer: This website documents my personal portfolio tracking and
      data experiments. Nothing here constitutes financial or investment
      advice.</em
    >
  </p>
</section>
<p><span class=\"cod\">Data accurate as of 08 December 2026 at 4:00 PM EST (US Market Close).</span></p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Annualized Return (XIRR) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 08 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Annualized Return (XIRR) from 12 November 2024 to 08 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-38.30%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">2.34%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">5.00%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">4.96%</span></td>
  </tr>
</table>
<div id=\"annualized-return-xirr\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Total ROI Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 08 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Total ROI from 12 November 2024 to 08 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-26.66%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">1.66%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">3.54%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">3.51%</span></td>
  </tr>
</table>
<div id=\"total-roi\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Net Profit (USD) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 08 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Net Profit (USD) from 12 November 2024 to 08 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-$12,349.90</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">$766.66</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">$1,640.56</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">$1,627.24</span></td>
  </tr>
</table>
<div id=\"net-profit\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Stock Investments from 12 November 2024 to 08 December 2026 versus hypothetical investments of the same amounts on NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA).</h2>

<!-- Isolated Terminal Style Table Container Start --> 
<div id=\"jaime-portfolio-terminal-table-root\"></div> 
<script> 
(function() { 
    const container = document.getElementById(\"jaime-portfolio-terminal-table-root\"); 
    if (!container) return; 

    // Create an isolated Shadow DOM boundary to block website CSS
    const shadow = container.attachShadow({ mode: \"closed\" }); 
    
    shadow.innerHTML = `
    <style> 
    :host { 
        display: block; 
        width: 100%; 
        margin: 20px 0; 
        box-sizing: border-box; 
    } 
    * { 
        box-sizing: border-box; 
    } 
    .table-wrapper { 
        width: 100%; 
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch; 
        background-color: #000000 !important; 
        padding: 10px; 
        border-radius: 4px; 
    } 
    table { 
        width: 100%; 
        border-collapse: collapse !important; 
        text-align: left; 
        font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif !important; 
        font-size: 14px !important; 
        line-height: 1.5 !important; 
        border: 1px solid #333333 !important; 
        background-color: #000000 !important; 
        color: #00ff00 !important; 
    } 
    th { 
        background-color: #111111 !important; 
        border-bottom: 2px solid #333333 !important; 
        padding: 12px !important; 
        font-weight: 600 !important; 
        color: #00ff00 !important; 
    } 
    tr { 
        border-bottom: 1px solid #222222 !important; 
    } 
    td { 
        padding: 12px !important; 
        vertical-align: middle !important; 
    } 
    .font-bold { 
        font-weight: bold !important; 
    } 
    .font-italic { 
        font-style: italic !important; 
    } 
    .indent-sub { 
        padding-left: 24px !important; 
    } 
    .row-hypothetical { 
        background-color: #050505 !important; 
    } 
    </style> 
    <div class=\"table-wrapper\"> 
        <table> 
            <thead> 
                <tr> 
                    <th>Category / Investment Strategy</th> 
                    <th>Amount Invested</th> 
                    <th>Net Profit (USD)</th> 
                    <th>Total ROI</th> 
                    <th>Annualized Return (XIRR)</th> 
                </tr> 
            </thead> 
            <tbody> 
                <tr> 
                    <td class=\"font-bold\">Jaime Montoya's stock portfolio</td> 
                    <td class=\"font-bold\">$46,323.37</td> 
                    <td class=\"font-bold\">-$12,349.90</td> 
                    <td class=\"font-bold\">-26.66%</td> 
                    <td class=\"font-bold\">-38.30%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>NVIDIA (NVDA) Total</strong></td> 
                    <td class=\"font-italic\">$39,619.36</td> 
                    <td class=\"font-italic\">-$12,270.86</td> 
                    <td class=\"font-italic\">-30.97%</td> 
                    <td class=\"font-italic\">-38.77%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Apple (AAPL) Total</strong></td> 
                    <td class=\"font-italic\">$6,445.21</td> 
                    <td class=\"font-italic\">-$74.09</td> 
                    <td class=\"font-italic\">-1.15%</td> 
                    <td class=\"font-italic\">-14.98%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Amazon (AMZN) Total</strong></td> 
                    <td class=\"font-italic\">$203.80</td> 
                    <td class=\"font-italic\">-$0.08</td> 
                    <td class=\"font-italic\">-0.04%</td> 
                    <td class=\"font-italic\">-13.35%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Pfizer (PFE) Total</strong></td> 
                    <td class=\"font-italic\">$55.00</td> 
                    <td class=\"font-italic\">-$4.86</td> 
                    <td class=\"font-italic\">-8.84%</td> 
                    <td class=\"font-italic\">-17.55%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">NASDAQ-100 (QQQ)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$766.66</td> 
                    <td class=\"font-bold\">+1.66%</td> 
                    <td class=\"font-bold\">+2.34%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">S&P 500 (SPY)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$1,640.56</td> 
                    <td class=\"font-bold\">+3.54%</td> 
                    <td class=\"font-bold\">+5.00%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">Dow Jones (DIA)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$1,627.24</td> 
                    <td class=\"font-bold\">+3.51%</td> 
                    <td class=\"font-bold\">+4.96%</td> 
                </tr> 
            </tbody> 
        </table> 
    </div>`; 
})(); 
</script> 
<!-- Isolated Terminal Style Table Container End -->

<!-- Credits: https://share.google/aimode/yQsVJmze8gidycuiR -->  
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's investments from 12 April 2024 to 08 December 2026.</h2>
  <ul>
    <li><a href=\"beat-the-market/Capital.html\" target=\"_blank\" rel=\"noopener noreferrer\">Capital including chronological net worth resulting from investments and amounts in (a) Mutual funds (b) Bank accounts (c) Stock market. Data available from 5 May 2024 to 08 December 2026.</a>
	<li><a href=\"beat-the-market/STOCKS.html\" target=\"_blank\" rel=\"noopener noreferrer\">Stock profits from 12 Nov 2024 to 08 December 2026.</a>
    <li><a href=\"beat-the-market/AAPL.html\" target=\"_blank\" rel=\"noopener noreferrer\">Apple Inc. (AAPL) investments from 12 November 2026 to 08 December 2026.</a>
    <li><a href=\"beat-the-market/NVDA.html\" target=\"_blank\" rel=\"noopener noreferrer\">Nvidia Corporation (NVDA) investments from 12 November 2024 to 08 December 2026.</a>
    <li><a href=\"beat-the-market/AMZN.html\" target=\"_blank\" rel=\"noopener noreferrer\">Amazon.com, Inc. (AMZN) investments from 18 November 2024 to 19 November 2024.</a>
    <li><a href=\"beat-the-market/PFE.html\" target=\"_blank\" rel=\"noopener noreferrer\">Pfizer Inc. (PFE) investments from 7 January 2025 to 1 July 2025.</a>
	<li><a href=\"beat-the-market/MutualFundsPlusStocks.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds plus stocks investments total profits from 12 April 2024 to 08 December 2026.</a>
	<li><a href=\"beat-the-market/MutualFunds.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds profits from 12 Apr 2024 to 08 December 2026.</a>
  </ul>
  <hr>
  <div id=\"jaime-montoya-capital\"></div>
  <hr>
<section id=\"methodology\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Strategy & Methodology</h2>
  <ul>
    <li><strong>Per-Tranche Selection &amp; Sizing:</strong> On each deployment, dynamically select 1 to 10 companies from the current global top 10 by market cap using conviction weighting—allowing the overall portfolio to diversify naturally across cycles as market leaders rotate.</li>
    <li><strong>Execution &amp; Costs:</strong> Deploy $4,000+ tranches wired from El Salvador (~$39.55 fees) via IBKR Pro Tiered pricing ($0.0035/share; ~$0.35–$3.50 per batch), keeping total friction around 1.00%–1.08%.</li>
    <li><strong>Perpetual Milestone Cycles &amp; Exits:</strong> Accumulate capital across multi-year horizons tailored to each major life milestone (starting with a ~3-year house mortgage payoff), restarting cleanly after each milestone. Exits follow a 3-tier non-reckless framework (dinosaur pruning, winner harvesting, and drawdown holding) while benchmarking XIRR daily against QQQ, SPY, and DIA at 4:00 PM EST.</li>
    <li>
  </ul>
</section>
<hr>
<section id=\"key-observations\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Key Observations</h2>
  <ul>
    <li>
      <strong>Legacy Concentration &amp; Organic Diversification:</strong> Past single-stock concentration in <strong>NVIDIA (NVDA)</strong>—which represents <strong>85.53%</strong> ($39,619.36) of total invested capital ($46,323.37)—continues to drive <strong>98.09%</strong> of the portfolio's unrealized drawdown (-$11,579.34 of the -$11,805.28 total net loss, or -25.48% total ROI / -36.86% XIRR). Recent capital deployment into <strong>Apple (AAPL)</strong> ($6,445.21 invested, currently -3.43% ROI / -$221.00) marks the active execution of broadening exposure across the world's top 10 companies by market capitalization to gradually dilute single-stock risk without triggering forced losses.
    </li>
    <li>
      <strong>Benchmark Performance &amp; Opportunity Cost:</strong> Over the same period (12 November 2024 to 06 December 2026), identical cash flows deployed into passive index ETFs would have generated positive returns across all three benchmarks: <strong>S&amp;P 500 (SPY)</strong> at <strong>+7.26%</strong> total ROI (+10.37% XIRR / +$3,362.97), <strong>NASDAQ-100 (QQQ)</strong> at <strong>+6.29%</strong> total ROI (+9.00% XIRR / +$2,914.73), and <strong>Dow Jones (DIA)</strong> at <strong>+4.40%</strong> total ROI (+6.30% XIRR / +$2,037.26). This creates a current performance spread of <strong>$13,842.54 to $15,168.25</strong> between the active portfolio and passive indexing, underscoring the short-term volatility trade-off of concentrated stock picking.
    </li>
    <li>
      <strong>Disciplined Fee Optimization &amp; Batching:</strong> Executing international wires from El Salvador (~$39.55 USD in wire fees and taxes) alongside Interactive Brokers Tiered pricing (~$3.50–$3.80 across 10 orders) makes batch size critical. Waiting to deploy surplus savings in <strong>$4,000+ USD tranches</strong> keeps total cross-border and execution friction near <strong>~1.08%</strong> (and shrinking as tranche sizes scale), preserving capital efficiency before market exposure begins.
    </li>
    <li>
      <strong>Patience &amp; Ex-Top-10 Pruning Discipline:</strong> Under the non-reckless exit framework, underwater top-10 leaders (<strong>NVDA</strong>, <strong>AAPL</strong>, and <strong>AMZN</strong>) are held patiently through drawdowns rather than liquidated prematurely. Meanwhile, <strong>Pfizer (PFE)</strong> ($55.00 invested, currently -8.84% ROI / -$4.86) serves as a live test case for <em>Dinosaur Pruning</em>—held until it reaches breakeven or above before clearing it out to redeploy into current top-10 market-cap contenders.
    </li>
  </ul>
</section>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest companies in the world by market capitalization, last updated 08 December 2026.</h2>
  <p>A live ranking of the world's top 10 companies by market capitalization, serving as the active investment universe for new $4,000+ deployments and the benchmark for pruning former top-10 laggards.</p>
  <div id=\"richest-company\"></div>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest people, last updated 08 December 2026.</h2>
  <p>A live ranking of the world's top 10 wealthiest individuals, offering broader context on the founders and leaders driving global equity value.</p>
  <div id=\"richest-people\"></div>
  <hr>
  ";
  $index->Display();
?>