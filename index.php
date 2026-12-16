<?php
  require("home.php");
  $index = new HomePage();
  $index->content .= "
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Mission</h2>
<p>To outperform index ETFs (QQQ, SPY, DIA) through a live, real-money portfolio experiment with individual stocks.</p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Vision</h2>
<p>To demonstrate that disciplined individual stock selection can beat passive indexing over a lifetime.</p>
<!--<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Goals</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li><strong>Sector Alignment:</strong> Match live S&amp;P 500 GICS weights across all 11 sectors on every purchase.</li>
    <li><strong>Consensus Selection:</strong> Buy the top-scoring S&amp;P 500 stock per sector using an objective ensemble rubric (Seeking Alpha Quant, Morningstar, and Zacks).</li>
    <li><strong>Open Tracking:</strong> Log real-money trades, cash flows, and purchase-day scorecards against QQQ, SPY, and DIA.</li>
</ul>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Objectives</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li><strong>$5,000+ Batches:</strong> Save at least $5,000 USD locally before wiring to Interactive Brokers (IBKR Pro – Tiered) to keep transfer drag near 0.80% and 11-trade commissions at $3.85.</li>
  <li><strong>Milestone Exits Only:</strong> Avoid routine turnover and liquidate only during bull markets for major goals, such as a $90,000 mortgage payoff or graduate degree.</li>
</ul>-->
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
<!--<p><span class=\"cod\">Data accurate as of 15 December 2026 at 4:00 PM EST (US Market Close).</span></p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Annualized Return (XIRR) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 15 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Annualized Return (XIRR) from 12 November 2024 to 15 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-21.76%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">9.73%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">7.78%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">5.27%</span></td>
  </tr>
</table>
<div id=\"annualized-return-xirr\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Total ROI Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 15 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Total ROI from 12 November 2024 to 15 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-29.28%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">14.79%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">11.74%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">7.89%</span></td>
  </tr>
</table>
<div id=\"total-roi\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Net Profit (USD) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 15 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Net Profit (USD) from 12 November 2024 to 15 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-$13,561.46</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">$6,849.24</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">$5,440.24</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">$3,653.53</span></td>
  </tr>
</table>
<div id=\"net-profit\"></div>
<hr>-->
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Stock Investments from 12 November 2024 to 15 December 2026 versus hypothetical investments of the same amounts on NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA).</h2>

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
                    <td class=\"font-bold\">-$13,909.73</td> 
                    <td class=\"font-bold\">-30.03%</td> 
                    <td class=\"font-bold\">-22.25%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>NVIDIA (NVDA) Total</strong></td> 
                    <td class=\"font-italic\">$39,619.36</td> 
                    <td class=\"font-italic\">-$13,453.12</td> 
                    <td class=\"font-italic\">-33.96%</td> 
                    <td class=\"font-italic\">-41.82%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Apple (AAPL) Total</strong></td> 
                    <td class=\"font-italic\">$6,445.21</td> 
                    <td class=\"font-italic\">-$451.66</td> 
                    <td class=\"font-italic\">-7.01%</td> 
                    <td class=\"font-italic\">-56.34%</td> 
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
                    <td class=\"font-bold\">+$8,097.28</td> 
                    <td class=\"font-bold\">+17.48%</td> 
                    <td class=\"font-bold\">+11.39%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">S&P 500 (SPY)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$6,113.28</td> 
                    <td class=\"font-bold\">+13.20%</td> 
                    <td class=\"font-bold\">+8.68%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">Dow Jones (DIA)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$3,935.58</td> 
                    <td class=\"font-bold\">+8.50%</td> 
                    <td class=\"font-bold\">+5.64%</td> 
                </tr> 
            </tbody> 
        </table> 
    </div>`; 
})(); 
</script> 
<!-- Isolated Terminal Style Table Container End -->

<!-- Credits: https://share.google/aimode/yQsVJmze8gidycuiR -->  
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's investments from 12 April 2024 to 15 December 2026.</h2>
  <ul>
    <li><a href=\"beat-the-market/Capital.html\" target=\"_blank\" rel=\"noopener noreferrer\">Capital including chronological net worth resulting from investments and amounts in (a) Mutual funds (b) Bank accounts (c) Stock market. Data available from 5 May 2024 to 15 December 2026.</a>
	<li><a href=\"beat-the-market/STOCKS.html\" target=\"_blank\" rel=\"noopener noreferrer\">Stock profits from 12 Nov 2024 to 15 December 2026.</a>
    <li><a href=\"beat-the-market/AAPL.html\" target=\"_blank\" rel=\"noopener noreferrer\">Apple Inc. (AAPL) investments from 12 November 2026 to 15 December 2026.</a>
    <li><a href=\"beat-the-market/NVDA.html\" target=\"_blank\" rel=\"noopener noreferrer\">Nvidia Corporation (NVDA) investments from 12 November 2024 to 15 December 2026.</a>
    <li><a href=\"beat-the-market/AMZN.html\" target=\"_blank\" rel=\"noopener noreferrer\">Amazon.com, Inc. (AMZN) investments from 18 November 2024 to 19 November 2024.</a>
    <li><a href=\"beat-the-market/PFE.html\" target=\"_blank\" rel=\"noopener noreferrer\">Pfizer Inc. (PFE) investments from 7 January 2025 to 1 July 2025.</a>
	<li><a href=\"beat-the-market/MutualFundsPlusStocks.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds plus stocks investments total profits from 12 April 2024 to 15 December 2026.</a>
	<li><a href=\"beat-the-market/MutualFunds.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds profits from 12 Apr 2024 to 15 December 2026.</a>
  </ul>
  <hr>
  <div id=\"jaime-montoya-capital\"></div>
  <!--<hr>
<section id=\"methodology\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Strategy & Methodology</h2>
  <p>
    Every deployment follows a deterministic, rules-based process so any human or AI auditor can reproduce the exact 11-stock order list on execution day.
  </p>
  <h3>Step 1 – $5,000+ Batching &amp; Execution</h3>
  <ul>
    <li><strong>Wire Minimum:</strong> Accumulate $5,000+ USD locally before wiring to Interactive Brokers (<strong>IBKR Pro – Tiered</strong>).</li>
    <li><strong>Market Open Orders:</strong> Deploy the full net USD balance across 11 fractional orders via IBKR BasketTrader as soon as possible after the U.S. market opens.</li>
  </ul>
  <h3>Step 2 – Live S&amp;P 500 Sector Weights</h3>
  <ul>
    <li><strong>Proportional Split:</strong> Capture live market-cap weights for all <strong>11 GICS sectors</strong> on purchase day and normalize them to <strong>100.00%</strong>.</li>
    <li><strong>Order Formula:</strong> <code>Sector_Order_USD = Net_Cleared_Balance_USD &times; Normalized_Sector_Weight</code>.</li>
  </ul>
  <h3>Step 3 – Multi-Authority Consensus Rubric (0–100 Scale)</h3>
  <p>
    Active S&amp;P 500 stocks in each sector are scored using three institutional rating sources normalized to a <strong>0–100 scale</strong>:
  </p>
  <ul>
    <li>
      <strong>1. Seeking Alpha Quant (33.33%):</strong> Daily sector-relative Valuation, Growth, Profitability, Momentum, and EPS Revisions (<code>1.00</code>–<code>5.00</code>).<br>
      <code>SA_Score = MIN(100, MAX(0, (SA_Quant - 1) &times; 25))</code>
    </li>
    <li>
      <strong>2. Morningstar Stars &amp; Moat (33.33%):</strong> Star rating (<code>1</code>–<code>5</code>) plus economic moat bonus (<code>Wide = +10</code>, <code>Narrow = +5</code>, <code>None = 0</code>).<br>
      <code>MStar_Score = MIN(100, (Stars &times; 20) + Moat_Bonus)</code>
    </li>
    <li>
      <strong>3. Zacks Rank &amp; VGM (33.33%):</strong> Zacks Rank (<code>#1</code>–<code>#5</code>) plus Value-Growth-Momentum grade adjustment (<code>A = 0</code>, <code>B = -5</code>, <code>C = -10</code>, <code>D = -15</code>, <code>F = -20</code>).<br>
      <code>Zacks_Score = MIN(100, MAX(0, ((6 - Zacks_Rank) &times; 20) + VGM_Adjustment))</code>
    </li>
  </ul>
  <p>
    <strong>Winner Selection:</strong><br>
    <code>Consensus_Score = (SA_Score + MStar_Score + Zacks_Score) / 3</code><br>
    The highest-scoring S&amp;P 500 stock in each sector receives 100% of that sector's USD allocation. <em>(Tie-breaker: Wider Morningstar Moat, then higher Seeking Alpha Quant rating).</em>
  </p>
  <h3>Step 4 – Bull-Market Milestone Exits</h3>
  <ul>
    <li><strong>No Routine Rebalancing:</strong> Past winners are held indefinitely regardless of future rank shifts.</li>
    <li><strong>Opportunistic Sales:</strong> Shares are sold only during bull-market conditions to fund major life milestones, starting with a <strong>$90,000 mortgage target</strong>.</li>
  </ul>
</section>
<hr>
<section id=\"key-observations\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Key Observations</h2>
  <ul>
    <li><strong>Early Drawdown Context:</strong> Concentrated picks from late 2024 through December 2026 posted a -21.76% XIRR (-$13,561.46 net profit), trailing QQQ (+9.73%), SPY (+7.78%), and DIA (+5.27%).</li>
    <li><strong>Consensus Factor Upgrade:</strong> Blending three institutional rating engines across all 11 sectors reduces single-stock risk while targeting high-ROIC compounders.</li>
    <li><strong>Lower Friction Drag:</strong> Batching $5,000+ wires trims transfer costs to ~0.80%, while IBKR Pro (Tiered) keeps 11 fractional orders at $3.85 total.</li>
  </ul>
</section>
  <hr>
<section id=\"key-observations\">  
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Hypothetical $5,000.00 Deployment: Stocks I Would Buy on 15 December 2026 (and Why)</h2>
<table>
  <thead>
    <tr>
      <th>GICS Sector</th>
      <th>Normalized Weight</th>
      <th>USD Allocation ($5,000)</th>
      <th>Selected Company (1 per Sector)</th>
      <th>Why It Would Be Bought (Rubric Rationale)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Information Technology</td>
      <td>33.27%</td>
      <td>$1,663.34</td>
      <td>Amphenol (APH)</td>
      <td>Earned a Zacks Rank #1 (Strong Buy) in Dec 2026 from upward AI interconnect earnings revisions alongside strong SA Quant growth and profitability grades.</td>
    </tr>
    <tr>
      <td>Financials</td>
      <td>13.09%</td>
      <td>$654.35</td>
      <td>Invesco (IVZ)</td>
      <td>Carries a Zacks Rank #1 (Strong Buy) driven by rising consensus EPS estimates, AUM inflows, and attractive valuation metrics on SA Quant.</td>
    </tr>
    <tr>
      <td>Health Care</td>
      <td>10.29%</td>
      <td>$514.49</td>
      <td>Zoetis (ZTS)</td>
      <td>Holds a Morningstar Wide Economic Moat (+10 rubric bonus) while trading at an undervalued 4–5 Star discount with high SA Quant profitability.</td>
    </tr>
    <tr>
      <td>Consumer Discretionary</td>
      <td>10.29%</td>
      <td>$514.49</td>
      <td>Amazon.com (AMZN)</td>
      <td>Combines a Morningstar Wide Moat rating with Top-10 SA Quant momentum/EPS revisions from AWS AI demand and retail margin expansion.</td>
    </tr>
    <tr>
      <td>Communication Services</td>
      <td>9.69%</td>
      <td>$484.52</td>
      <td>Alphabet (GOOGL)</td>
      <td>Pairs a Morningstar Wide Economic Moat (+10 bonus) with top-decile profitability and earnings revision scores in Seeking Alpha Quant.</td>
    </tr>
    <tr>
      <td>Industrials</td>
      <td>8.29%</td>
      <td>$414.59</td>
      <td>TransDigm Group (TDG)</td>
      <td>Rated a Morningstar 4-Star Wide-Moat aerospace leader, giving it strong MStar_Score points plus durable ROIC and pricing power.</td>
    </tr>
    <tr>
      <td>Consumer Staples</td>
      <td>5.89%</td>
      <td>$294.71</td>
      <td>Campbell's (CPB)</td>
      <td>Highlighted by Morningstar in Dec 2026 as a 5-Star undervalued stock (100 base MStar points before moat) trading at a steep discount to fair value.</td>
    </tr>
    <tr>
      <td>Energy</td>
      <td>3.50%</td>
      <td>$174.83</td>
      <td>APA Corporation (APA)</td>
      <td>Added to the Zacks Rank #1 (Strong Buy) list on Dec 11, 2026 following a +22.1% surge in consensus earnings estimates and strong value grades.</td>
    </tr>
    <tr>
      <td>Utilities</td>
      <td>2.10%</td>
      <td>$104.90</td>
      <td>NextEra Energy (NEE)</td>
      <td>Blends a Morningstar Narrow Moat (+5 bonus) and regulated renewable cash-flow growth with solid long-term earnings visibility.</td>
    </tr>
    <tr>
      <td>Real Estate</td>
      <td>1.90%</td>
      <td>$94.91</td>
      <td>Prologis (PLD)</td>
      <td>Dominant global logistics REIT scale supports a Morningstar moat bonus and steady funds-from-operations (FFO) growth relative to peers.</td>
    </tr>
    <tr>
      <td>Materials</td>
      <td>1.70%</td>
      <td>$84.92</td>
      <td>Ecolab (ECL)</td>
      <td>Named to Morningstar's Dec 2026 Best Growth Stocks list with a Wide Economic Moat (+10 bonus) and Exemplary capital allocation.</td>
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <th>Total</th>
      <th>100.00%</th>
      <th>$5,000.00</th>
      <th>11 Companies Total</th>
      <th>100% of each sector's allocation goes to its single top-scoring S&amp;P 500 stock</th>
    </tr>
  </tfoot>
</table>-->
<!-- Credits: https://share.google/aimode/tl0e6PTTpKwcNpvnx -->
</section>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest companies in the world by market capitalization, last updated 15 December 2026.</h2>
  <p>Top 10 global companies ranked by market capitalization, offering a snapshot of the world's largest publicly traded corporations and overall market concentration.</p>
  <div id=\"richest-company\"></div>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest people, last updated 15 December 2026.</h2>
  <p>Top 10 wealthiest individuals worldwide, providing a snapshot of global net worth rankings and major corporate ownership.</p>
  <div id=\"richest-people\"></div>
  <hr>
  ";
  $index->Display();
?>