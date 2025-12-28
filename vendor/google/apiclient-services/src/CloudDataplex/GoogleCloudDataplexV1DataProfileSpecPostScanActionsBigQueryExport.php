<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileSpecPostScanActionsBigQueryExport extends \Google\Model
{
  
  public $resultsTable;

  
  public function setResultsTable($resultsTable)
  {
    $this->resultsTable = $resultsTable;
  }
  
  public function getResultsTable()
  {
    return $this->resultsTable;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileSpecPostScanActionsBigQueryExport::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileSpecPostScanActionsBigQueryExport');
