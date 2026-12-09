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
  <li><strong>Proportional Wealth Growth:</strong> Outperform passive index funds through custom sector leadership selection.</li>
  <li><strong>Phased Population &amp; Milestones:</strong> Systematically populate industries from largest to smallest.</li>
  <li><strong>Transparency:</strong> Openly track real-money performance across all market cycles.</li>
</ul>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Objectives</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li><strong>Performance &amp; Sizing:</strong> Outperform major index benchmarks over the long term via disciplined capital deployment.</li>
  <li><strong>Risk &amp; Operations:</strong> Avoid emotional selling and publish regular performance updates.</li>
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
<p><span class=\"cod\">Data accurate as of 09 December 2026 at 4:00 PM EST (US Market Close).</span></p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Annualized Return (XIRR) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 09 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Annualized Return (XIRR) from 12 November 2024 to 09 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-35.29%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">23.85%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">19.94%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">15.12%</span></td>
  </tr>
</table>
<div id=\"annualized-return-xirr\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Total ROI Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 09 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Total ROI from 12 November 2024 to 09 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-24.69%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">17.59%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">14.77%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">11.26%</span></td>
  </tr>
</table>
<div id=\"total-roi\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Net Profit (USD) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 09 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Net Profit (USD) from 12 November 2024 to 09 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-$11,438.67</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">$8,147.82</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">$6,842.19</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">$5,214.65</span></td>
  </tr>
</table>
<div id=\"net-profit\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Stock Investments from 12 November 2024 to 09 December 2026 versus hypothetical investments of the same amounts on NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA).</h2>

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
                    <td class=\"font-bold\">-$11,438.67</td> 
                    <td class=\"font-bold\">-24.69%</td> 
                    <td class=\"font-bold\">-35.29%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>NVIDIA (NVDA) Total</strong></td> 
                    <td class=\"font-italic\">$39,619.36</td> 
                    <td class=\"font-italic\">-$11,315.60</td> 
                    <td class=\"font-italic\">-28.56%</td> 
                    <td class=\"font-italic\">-35.60%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Apple (AAPL) Total</strong></td> 
                    <td class=\"font-italic\">$6,445.21</td> 
                    <td class=\"font-italic\">-$118.13</td> 
                    <td class=\"font-italic\">-1.83%</td> 
                    <td class=\"font-italic\">-22.13%</td> 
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
                    <td class=\"font-bold\">+$8,147.82</td> 
                    <td class=\"font-bold\">+17.59%</td> 
                    <td class=\"font-bold\">+23.85%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">S&P 500 (SPY)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$6,842.19</td> 
                    <td class=\"font-bold\">+14.77%</td> 
                    <td class=\"font-bold\">+19.94%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">Dow Jones (DIA)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$5,214.65</td> 
                    <td class=\"font-bold\">+11.26%</td> 
                    <td class=\"font-bold\">+15.12%</td> 
                </tr> 
            </tbody> 
        </table> 
    </div>`; 
})(); 
</script> 
<!-- Isolated Terminal Style Table Container End -->

<!-- Credits: https://share.google/aimode/yQsVJmze8gidycuiR -->  
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's investments from 12 April 2024 to 09 December 2026.</h2>
  <ul>
    <li><a href=\"beat-the-market/Capital.html\" target=\"_blank\" rel=\"noopener noreferrer\">Capital including chronological net worth resulting from investments and amounts in (a) Mutual funds (b) Bank accounts (c) Stock market. Data available from 5 May 2024 to 09 December 2026.</a>
	<li><a href=\"beat-the-market/STOCKS.html\" target=\"_blank\" rel=\"noopener noreferrer\">Stock profits from 12 Nov 2024 to 09 December 2026.</a>
    <li><a href=\"beat-the-market/AAPL.html\" target=\"_blank\" rel=\"noopener noreferrer\">Apple Inc. (AAPL) investments from 12 November 2026 to 09 December 2026.</a>
    <li><a href=\"beat-the-market/NVDA.html\" target=\"_blank\" rel=\"noopener noreferrer\">Nvidia Corporation (NVDA) investments from 12 November 2024 to 09 December 2026.</a>
    <li><a href=\"beat-the-market/AMZN.html\" target=\"_blank\" rel=\"noopener noreferrer\">Amazon.com, Inc. (AMZN) investments from 18 November 2024 to 19 November 2024.</a>
    <li><a href=\"beat-the-market/PFE.html\" target=\"_blank\" rel=\"noopener noreferrer\">Pfizer Inc. (PFE) investments from 7 January 2025 to 1 July 2025.</a>
	<li><a href=\"beat-the-market/MutualFundsPlusStocks.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds plus stocks investments total profits from 12 April 2024 to 09 December 2026.</a>
	<li><a href=\"beat-the-market/MutualFunds.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds profits from 12 Apr 2024 to 09 December 2026.</a>
  </ul>
  <hr>
  <div id=\"jaime-montoya-capital\"></div>
  <hr>
<section id=\"methodology\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Strategy & Methodology</h2>
  <ul>
    <li><strong>Phase 1 – Top-Down Industry Population:</strong> Deploy capital into top market-cap companies across unpopulated industries.</li>
  <li><strong>Phase 2 – Market-Weight Alignment:</strong> Direct subsequent tranches to underweight leaders to align with live weights.</li>
  <li><strong>Execution &amp; Costs:</strong> Leverage tiered pricing and batched transfers to minimize transaction friction.</li>
  <li><strong>Perpetual Milestone Cycles &amp; Exits:</strong> Execute multi-year accumulation with benchmark comparisons against QQQ, SPY, and DIA.</li>
  </ul>
</section>
<hr>
<section id=\"key-observations\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Key Observations</h2>
  <ul>
    <li>
      <strong>Benchmark Spread &amp; Opportunity Cost:</strong> From 12 November 2024 to 09 December 2026, the active stock portfolio posted an annualized return (XIRR) of <strong>-35.29%</strong> and a total ROI of <strong>-24.69%</strong> (<strong>-$11,438.67</strong> net loss), trailing passive benchmarks across every metric. The portfolio underperformed <strong>NASDAQ-100 (QQQ)</strong> by <strong>59.14 percentage points</strong> in XIRR (<strong>23.85%</strong> vs. <strong>-35.29%</strong>) and <strong>42.28 percentage points</strong> in total ROI (<strong>17.59%</strong> vs. <strong>-24.69%</strong>), representing a <strong>$19,586.49</strong> opportunity-cost gap (<strong>$8,147.82</strong> hypothetical profit vs. <strong>-$11,438.67</strong> actual). Against <strong>S&amp;P 500 (SPY)</strong> and <strong>Dow Jones (DIA)</strong>, the XIRR spreads stand at <strong>-55.23 percentage points</strong> (<strong>19.94%</strong> benchmark) and <strong>-50.41 percentage points</strong> (<strong>15.12%</strong> benchmark), translating to dollar spreads of <strong>-$18,280.86</strong> and <strong>-$16,653.32</strong>, respectively.
    </li>
    <li>
      <strong>Early-Stage Concentration &amp; Drawdown Drag:</strong> Active single-stock positions&mdash;including <strong>Apple (AAPL)</strong>, <strong>Nvidia (NVDA)</strong>, <strong>Amazon (AMZN)</strong>, and <strong>Pfizer (PFE)</strong>&mdash;have experienced pronounced drawdown drag during the initial industry-population phase, highlighting the short-term volatility of concentrated equity bets relative to broad index exposure.
    </li>
    <li>
      <strong>Systematic Rebalancing &amp; Dilution:</strong> Ongoing capital deployment focuses on diluting legacy single-stock concentration by populating under-represented industries from largest to smallest market capitalization, aligning portfolio weights with live market structure rather than reacting to short-term price swings.
    </li>
    <li>
      <strong>Cost Control &amp; Breakeven Discipline:</strong> Execution remains anchored to structured USD tranches to minimize transaction friction, while existing positions are held through drawdowns under strict, pre-defined pruning rules triggered upon reaching breakeven.
    </li>
  </ul>
</section>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest companies in the world by market capitalization, last updated 09 December 2026.</h2>
  <p>A live ranking of global market-cap leaders providing macro context for the strategy.</p>
  <div id=\"richest-company\"></div>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest people, last updated 09 December 2026.</h2>
  <p>A live ranking of the world's top 10 wealthiest individuals, offering broader context on equity value leaders.</p>
  <div id=\"richest-people\"></div>
  <hr>
  ";
  $index->Display();
?>