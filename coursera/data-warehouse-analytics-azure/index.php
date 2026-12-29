<?php
  require("../../page.php");
  $index = new Page();
  $index->title = "Modern Data Warehouse Analytics in Microsoft Azure";
  $index->parentPage = "Coursera";
  $index->metaDescription = "Examine the components of a modern data warehouse. Understand the role of services like Azure Databricks, Azure Synapse Analytics, and Azure HDInsight.";
  require("data-warehouse-analytics-azure-book-info.php");
  require("data-warehouse-analytics-azure.php");
  $index->Display();
?>