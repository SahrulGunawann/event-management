<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualitySpecPostScanActionsBigQueryExport extends \Google\Model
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


class_alias(GoogleCloudDataplexV1DataQualitySpecPostScanActionsBigQueryExport::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualitySpecPostScanActionsBigQueryExport');
