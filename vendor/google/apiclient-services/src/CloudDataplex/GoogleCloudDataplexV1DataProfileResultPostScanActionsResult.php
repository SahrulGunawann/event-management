<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResultPostScanActionsResult extends \Google\Model
{
  protected $bigqueryExportResultType = GoogleCloudDataplexV1DataProfileResultPostScanActionsResultBigQueryExportResult::class;
  protected $bigqueryExportResultDataType = '';

  
  public function setBigqueryExportResult(GoogleCloudDataplexV1DataProfileResultPostScanActionsResultBigQueryExportResult $bigqueryExportResult)
  {
    $this->bigqueryExportResult = $bigqueryExportResult;
  }
  
  public function getBigqueryExportResult()
  {
    return $this->bigqueryExportResult;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResultPostScanActionsResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResultPostScanActionsResult');
