<?php
  require("../page.php");
  $index = new Page();
  $index->title = "The Two-Tier GICS Allocation Framework";
  $index->metaDescription = "The Two-Tier GICS Allocation Framework: a zero-fee, cash-flow rebalancing system investing in the #1 market-cap leaders across all 25 GICS Industry Groups.";
  $index->content .= "<h1>The Two-Tier GICS Allocation Framework</h1><p>A zero-fee, cash-flow rebalancing system investing in the #1 market-cap leaders across all 25 GICS Industry Groups.</p>";
  require("framework-info.php");
  $index->Display();
?>
