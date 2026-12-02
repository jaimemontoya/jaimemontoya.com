<?php
  require("home.php");
  $index = new HomePage();
  $index->content .= "
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Mission</h2>
<p>To beat the market with individual stocks over index ETFs, documented through a live portfolio experiment tracking real-money investments against QQQ, SPY, and DIA.</p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Vision</h2>
<p>To prove that disciplined individual stock picking can outperform passive indexing over a lifetime.</p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Goals</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li style=\"margin-bottom: 0.4rem;\">Achieve long-term wealth growth by building a high-conviction stock portfolio that outperforms passive index funds.</li>
  <li>Maintain 100% transparency by tracking real-money performance in public—through both gains and drawdowns.</li>
</ul>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Objectives</h2>
<ul style=\"margin: 0.5rem 0 1.5rem 0; padding-left: 1.25rem; line-height: 1.6;\">
  <li style=\"margin-bottom: 0.4rem;\">Outperform the annualized return (XIRR) and total ROI of QQQ, SPY, and DIA over multi-year horizons.</li>
  <li style=\"margin-bottom: 0.4rem;\">Avoid reckless losses and evaluate exits against the market rather than selling prematurely.</li>
  <li>Keep portfolio performance and net worth data updated after U.S. market close.</li>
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
<p><span class=\"cod\">Data accurate as of 01 December 2026 at 4:00 PM EST (US Market Close).</span></p>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Annualized Return (XIRR) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 01 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Annualized Return (XIRR) from 12 November 2024 to 01 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-10.92%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">14.32%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">12.22%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">8.55%</span></td>
  </tr>
</table>
<div id=\"annualized-return-xirr\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Total ROI Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 01 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Total ROI from 12 November 2024 to 01 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-15.11%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">21.72%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">18.40%</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">12.71%</span></td>
  </tr>
</table>
<div id=\"total-roi\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Net Profit (USD) Stock Portfolio Performance vs. NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA) from 12 November 2024 to 01 December 2026.</h2>
<table style=\"border-collapse: collapse; border: 1px solid #0f0;\">
  <tr>
    <th colspan=\"4\" style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Net Profit (USD) from 12 November 2024 to 01 December 2026</th>
  </tr>
  <tr>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Jaime Montoya's Stock Portfolio: <span class=\"cod\">-$6,999.43</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">NASDAQ-100 (QQQ): <span class=\"cod\">$10,062.29</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">S&P 500 (SPY): <span class=\"cod\">$8,525.11</span></td>
    <td style=\"border: 1px solid #0f0; padding: 10px; text-align: center;\">Dow Jones (DIA): <span class=\"cod\">$5,888.61</span></td>
  </tr>
</table>
<div id=\"net-profit\"></div>
<hr>
<h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's Stock Investments from 12 November 2024 to 01 December 2026 versus hypothetical investments of the same amounts on NASDAQ-100 (QQQ), S&P 500 (SPY), and Dow Jones (DIA).</h2>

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
                    <td class=\"font-bold\">-$6,999.43</td> 
                    <td class=\"font-bold\">-15.11%</td> 
                    <td class=\"font-bold\">-10.92%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>Apple (AAPL) Total</strong></td> 
                    <td class=\"font-italic\">$6,445.21</td> 
                    <td class=\"font-italic\">-$108.38</td> 
                    <td class=\"font-italic\">-1.68%</td> 
                    <td class=\"font-italic\">-27.80%</td> 
                </tr> 
                <tr> 
                    <td class=\"indent-sub\">&bull; <strong>NVIDIA (NVDA) Total</strong></td> 
                    <td class=\"font-italic\">$39,619.36</td> 
                    <td class=\"font-italic\">-$6,886.11</td> 
                    <td class=\"font-italic\">-17.38%</td> 
                    <td class=\"font-italic\">-22.08%</td> 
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
                    <td class=\"font-bold\">+$10,062.29</td> 
                    <td class=\"font-bold\">+21.72%</td> 
                    <td class=\"font-bold\">+14.32%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">S&P 500 (SPY)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$8,525.11</td> 
                    <td class=\"font-bold\">+18.40%</td> 
                    <td class=\"font-bold\">+12.22%</td> 
                </tr> 
                <tr class=\"row-hypothetical\"> 
                    <td class=\"font-bold\">Dow Jones (DIA)</td> 
                    <td>$46,323.37</td> 
                    <td class=\"font-bold\">+$5,888.61</td> 
                    <td class=\"font-bold\">+12.71%</td> 
                    <td class=\"font-bold\">+8.55%</td> 
                </tr> 
            </tbody> 
        </table> 
    </div>`; 
})(); 
</script> 
<!-- Isolated Terminal Style Table Container End -->

<!-- Credits: https://share.google/aimode/yQsVJmze8gidycuiR -->  
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Jaime Montoya's investments from 12 April 2024 to 01 December 2026.</h2>
  <ul>
    <li><a href=\"beat-the-market/Capital.html\" target=\"_blank\" rel=\"noopener noreferrer\">Capital including chronological net worth resulting from investments and amounts in (a) Mutual funds (b) Bank accounts (c) Stock market. Data available from 5 May 2024 to 01 December 2026.</a>
	<li><a href=\"beat-the-market/STOCKS.html\" target=\"_blank\" rel=\"noopener noreferrer\">Stock profits from 12 Nov 2024 to 01 December 2026.</a>
    <li><a href=\"beat-the-market/AAPL.html\" target=\"_blank\" rel=\"noopener noreferrer\">Apple Inc. (AAPL) investments from 12 November 2026 to 01 December 2026.</a>
    <li><a href=\"beat-the-market/NVDA.html\" target=\"_blank\" rel=\"noopener noreferrer\">Nvidia Corporation (NVDA) investments from 12 November 2024 to 01 December 2026.</a>
    <li><a href=\"beat-the-market/AMZN.html\" target=\"_blank\" rel=\"noopener noreferrer\">Amazon.com, Inc. (AMZN) investments from 18 November 2024 to 19 November 2024.</a>
    <li><a href=\"beat-the-market/PFE.html\" target=\"_blank\" rel=\"noopener noreferrer\">Pfizer Inc. (PFE) investments from 7 January 2025 to 1 July 2025.</a>
	<li><a href=\"beat-the-market/MutualFundsPlusStocks.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds plus stocks investments total profits from 12 April 2024 to 01 December 2026.</a>
	<li><a href=\"beat-the-market/MutualFunds.html\" target=\"_blank\" rel=\"noopener noreferrer\">Mutual funds profits from 12 Apr 2024 to 01 December 2026.</a>
  </ul>
  <hr>
  <div id=\"jaime-montoya-capital\"></div>
  <hr>
<section id=\"methodology\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Strategy & Methodology</h2>
  <ul>
    <li>
      <strong>Stock Selection Rule:</strong> Capital goes exclusively into the world's top company by market cap at purchase time as a long-term hold.
    </li>
    <li>
      <strong>Apples-to-Apples Benchmarking (XIRR):</strong> Investments are benchmarked against QQQ, SPY, and DIA on identical dates and amounts using XIRR for cash-flow timing.
    </li>
    <li>
      <strong>Price Appreciation Focus:</strong> Tracked via capital appreciation without dividend reinvestment modeling.
    </li>
    <li>
      <strong>Cross-Border Funding Costs:</strong> Funded via El Salvador wire transfers (~$39.55 USD fees/taxes), typically batched at $3,955+ USD to keep friction under 1%.
    </li>
    <li>
      <strong>Automated Market-Close Updates:</strong> Valuations update automatically post-U.S. market close (4:00 PM EST).
    </li>
  </ul>
</section>
<hr>
<section id=\"key-observations\">
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Key Observations</h2>
<ul>
  <li>
    <strong>Heavy Concentration Amplifies Drawdowns:</strong> While the strategy targets the #1 company by market cap, over 85% of total capital ($39,619 of $46,323) remains concentrated in NVIDIA (NVDA), which is currently driving a -15.11% total ROI (-$6,999.43 net loss). Meanwhile, newer allocations to Apple (AAPL)—which has reclaimed the #1 market cap spot at $5.21T—are already showing positive early momentum (+15.69% XIRR as of late November), illustrating how leadership rotation impacts a concentrated portfolio.
  </li>
  <li>
    <strong>Benchmark Resilience Highlights Opportunity Cost:</strong> Comparing identical cash flows against QQQ (+14.32% XIRR / +$10,062.29), SPY (+12.22% XIRR / +$8,525.11), and DIA (+8.55% XIRR / +$5,888.61) shows a performance gap of roughly $12,888 to $17,062 against passive indexes. Broad diversification continues to smooth out single-stock corrections while compounding steadily.
  </li>
  <li>
    <strong>Cross-Border Friction Demands Disciplined Batching:</strong> Paying ~$39.55 USD per international wire from El Salvador makes small, frequent buys inefficient; waiting to batch transfers at $3,955+ USD keeps transaction drag under 1% before capital is deployed.
  </li>
  <li>
    <strong>Multi-Year Patience Is Non-Negotiable:</strong> Outperforming resilient market benchmarks with a concentrated, buy-and-hold approach requires enduring steep interim volatility without abandoning the thesis prematurely.
  </li>
</ul>
</section>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest companies in the world by market capitalization, last updated 01 December 2026.</h2>
  <p>A live ranking of the world's top 10 companies by market capitalization, tracked to monitor global market leadership and the contenders competing behind #1.</p>
  <div id=\"richest-company\"></div>
  <hr>
  <h2 style=\"cursor: default; user-select: none; -webkit-font-smoothing: antialiased; font-family: Arial; font-size: 16px; font-weight: bold;\">Richest people, last updated 01 December 2026.</h2>
  <p>A live ranking of the world's top 10 wealthiest individuals, offering broader context on the founders and leaders driving global equity value.</p>
  <div id=\"richest-people\"></div>
  <hr>
  ";
  $index->Display();
?>