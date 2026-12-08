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
<p><span class=\"cod\">Data accurate as of 06 December 2026 at 4:00 PM EST (US Market Close).</span></p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Annualized Return (XIRR) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 06 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Annualized Return (XIRR) from 12 November 2024 to 06 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-36.86%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">9.00%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">10.37%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">6.30%</span></td>
  </tr>
</table>
<div id=\"annualized-return-xirr\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Total ROI Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 06 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Total ROI from 12 November 2024 to 06 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-25.48%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">6.29%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">7.26%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">4.40%</span></td>
  </tr>
</table>
<div id=\"total-roi\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Net Profit (USD) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 06 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Net Profit (USD) from 12 November 2024 to 06 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-$11,805.28</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">$2,914.73</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">$3,362.97</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">$2,037.26</span></td>
  </tr>
</table>
<div id=\"net-profit\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Stock Investments from 12 November 2024 to 06 December 2026 versus hypothetical investments of the same amounts on NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA).</h2>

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
                    <td class=\"font-bold\">-$11,805.28</td> 
                    <td class=\"font-bold\">-25.48%</td> 
                    <td class=\"font-bold\">-36.86%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Apple (AAPL) Total</strong></td> 
                    <td class=\"font-italic\">$6,445.21</td> 
                    <td class=\"font-italic\">-$221.00</td> 
                    <td class=\"font-italic\">-3.43%</td> 
                    <td class=\"font-italic\">-41.18%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>NVIDIA (NVDA) Total</strong></td> 
                    <td class=\"font-italic\">$39,619.36</td> 
                    <td class=\"font-italic\">-$11,579.34</td> 
                    <td class=\"font-italic\">-29.23%</td> 
                    <td class=\"font-italic\">-36.78%</td> 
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
                    <td class=\"font-bold\">+$2,914.73</td> 
                    <td class=\"font-bold\">+6.29%</td> 
                    <td class=\"font-bold\">+9.00%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">S&P 500 (SPY)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$3,362.97</td> 
                    <td class=\"font-bold\">+7.26%</td> 
                    <td class=\"font-bold\">+10.37%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">Dow Jones (DIA)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$2,037.26</td> 
                    <td class=\"font-bold\">+4.40%</td> 
                    <td class=\"font-bold\">+6.30%</td> 
                </tr> 
            </tbody> 
        </table> 
    </div>`; 
})(); 
</script> 
<!-- Isolated Terminal Style Table Container End -->

<!-- Credits: https://share.google/aimode/yQsVJmze8gidycuiR -->  
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's investments from 12 April 2024 to 06 December 2026.</h2>
  <ul>
    <li><a href=\"beat-the-market/Capital.html\" target=\"_blank\" rel=\"noopener noreferrer\">Capital including chronological net worth resulting from investments and amounts in (a) Mutual funds (b) Bank accounts (c) Stock market. Data available from 5 May 2024 to 06 December 2026.</a>
	<li><a href=\"beat-the-market/STOCKS.html\" target=\"_blank\" rel=\"noopener noreferrer\">Stock profits from 12 Nov 2024 to 06 December 2026.</a>
    <li><a href=\"beat-the-market/AAPL.html\" target=\"_blank\" rel=\"noopener noreferrer\">Apple Inc. (AAPL) investments from 12 November 2026 to 06 December 2026.</a>
    <li><a href=\"beat-the-market/NVDA.html\" target=\"_blank\" rel=\"noopener noreferrer\">Nvidia Corporation (NVDA) investments from 12 November 2024 to 06 December 2026.</a>
    <li><a href=\"beat-the-market/AMZN.html\" target=\"_blank\" rel=\"noopener noreferrer\">Amazon.com, Inc. (AMZN) investments from 18 November 2024 to 19 November 2024.</a>
    <li><a href=\"beat-the-market/PFE.html\" target=\"_blank\" rel=\"noopener noreferrer\">Pfizer Inc. (PFE) investments from 7 January 2025 to 1 July 2025.</a>
	<li><a href=\"beat-the-market/MutualFundsPlusStocks.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds plus stocks investments total profits from 12 April 2024 to 06 December 2026.</a>
	<li><a href=\"beat-the-market/MutualFunds.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds profits from 12 Apr 2024 to 06 December 2026.</a>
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
	a
    <li>
      <strong>Top-10 Market-Cap Selection Rule:</strong> Capital is deployed exclusively into the world's top 10 companies by market capitalization at the time of purchase, capturing established global leaders as well as rising contenders competing for the top spot.
    </li>
	<li>
	  <strong>High-Frequency Batched Deployments &amp; Fee Optimization:</strong> Capital is transferred via international wire from El Salvador (~$39.55 USD in wire fees and taxes) in batched tranches of $4,000+ USD (scaling upward alongside career income growth) whenever accumulated savings exceed a 1-month salary cash buffer. Trades are executed on Interactive Brokers (IBKR Pro) under the Tiered pricing schedule ($0.0035/share, ~$0.35 minimum per order—roughly ~$3.50–$3.80 total across 10 orders, or ~0.09% on a $4,000 tranche), keeping combined cross-border wire and execution friction near ~1.08% and declining as tranche sizes grow.
	</li>
	<li>
	  <strong>Goal-Based Perpetual Cycles:</strong> Investments are accumulated to fund major life milestones—such as paying off a mortgage or financing a second master's degree—after which the cycle immediately restarts, either from zero after a full liquidation or by continuing consistent deployments from the remaining equity base.
	</li>
	<li>
	  <strong>Disciplined, Non-Reckless Exit Framework:</strong> Positions are never liquidated prematurely or into temporary market drawdowns. When raising cash for a major milestone, exits are evaluated against the market in three tiers:
	  <ol>
        <li>
          <strong>Dinosaur Pruning:</strong> Priority is given to clearing out sluggish holdings that have fallen out of the top 10 by market cap and are losing pace, provided they are at or above breakeven.
        </li>
        <li>
          <strong>Winner Harvesting:</strong> When additional liquidity is needed, partial gains are trimmed from top-performing holdings trading near cycle highs while leaving core shares compounding.
        </li>
        <li>
          <strong>Drawdown Protection:</strong> Temporarily underwater top-10 holdings are held patiently rather than sold at a loss, relying on flexible milestone timelines until market conditions recover.
        </li>
      </ol>
	</li>
    <li>
      <strong>Apples-to-Apples Benchmarking (XIRR):</strong> Every deposit and withdrawal is mirrored on identical dates and dollar amounts against hypothetical investments in QQQ, SPY, and DIA using XIRR to account accurately for cash-flow timing.
    </li>
    <li>
      <strong>Price Appreciation Focus:</strong> Tracked via capital appreciation without dividend reinvestment modeling.
    </li>
    <li>
      <strong>Automated Market-Close Updates:</strong> Portfolio valuations, net worth figures, and benchmark comparisons update automatically after U.S. market close (4:00 PM EST).
    </li>
  </ul>
</section>
<hr>
<section id=\"key-observations\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Key Observations</h2>
  <ul>
    <li>
      <strong>Legacy Concentration &amp; Portfolio Drawdown:</strong> Past single-stock concentration in NVIDIA (NVDA) continues to drive the majority of the portfolio's equity exposure and unrealized drawdown&mdash;currently standing at a <strong>-25.48% total ROI</strong> (<strong>-36.86% XIRR</strong>, or <strong>-$11,805.28</strong> net loss). Transitioning future capital deployments across the world's top 10 companies by market capitalization is designed to gradually dilute single-stock risk organically without triggering forced losses during market pullbacks.
    </li>
    <li>
      <strong>Benchmark Performance &amp; Opportunity Cost:</strong> Over the same period (12 November 2024 to 06 December 2026), identical cash flows deployed into passive index ETFs would have generated positive returns across all three benchmarks: <strong>S&amp;P 500 (SPY)</strong> at <strong>+7.26% total ROI</strong> (<strong>+10.37% XIRR</strong> / <strong>+$3,362.97</strong>), <strong>NASDAQ-100 (QQQ)</strong> at <strong>+6.29% total ROI</strong> (<strong>+9.00% XIRR</strong> / <strong>+$2,914.73</strong>), and <strong>Dow Jones (DIA)</strong> at <strong>+4.40% total ROI</strong> (<strong>+6.30% XIRR</strong> / <strong>+$2,037.26</strong>). This creates a current performance spread of <strong>$13,842.54 to $15,168.25</strong> between the active portfolio and passive indexing, underscoring the short-term volatility trade-off of concentrated stock picking.
    </li>
    <li>
      <strong>Disciplined Fee Optimization &amp; Batching:</strong> Executing international wires from El Salvador (~$39.55 USD in wire fees and taxes) alongside Interactive Brokers Tiered pricing (~$3.50&ndash;$3.80 across 10 orders) makes batch size critical. Waiting to deploy surplus savings in <strong>$4,000+ USD tranches</strong> keeps total cross-border and execution friction near <strong>~1.08%</strong> (and shrinking as tranche sizes scale), preserving capital efficiency before market exposure begins.
    </li>
    <li>
      <strong>Patience Within Perpetual Milestone Cycles:</strong> Under the non-reckless exit framework, underwater top-10 leaders are held through drawdowns rather than liquidated prematurely, while milestone liquidity (such as mortgage paydowns or graduate tuition) relies on pruning sluggish ex-top-10 holdings at or above breakeven and trimming winners near cycle highs.
    </li>
  </ul>
</section>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest companies in the world by market capitalization, last updated 06 December 2026.</h2>
  <p>A live ranking of the world's top 10 companies by market capitalization, serving as the active investment universe for new $4,000+ deployments and the benchmark for pruning former top-10 laggards.</p>
  <div id=\"richest-company\"></div>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest people, last updated 06 December 2026.</h2>
  <p>A live ranking of the world's top 10 wealthiest individuals, offering broader context on the founders and leaders driving global equity value.</p>
  <div id=\"richest-people\"></div>
  <hr>
  ";
  $index->Display();
?>