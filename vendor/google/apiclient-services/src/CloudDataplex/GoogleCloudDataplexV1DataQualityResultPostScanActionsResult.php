<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityResultPostScanActionsResult extends \Google\Model
{
  protected $bigqueryExportResultType = GoogleCloudDataplexV1DataQualityResultPostScanActionsResultBigQueryExportResult::class;
  protected $bigqueryExportResultDataType = '';

  
  public function setBigqueryExportResult(GoogleCloudDataplexV1DataQualityResultPostScanActionsResultBigQueryExportResult $bigqueryExportResult)
  {
    $this->bigqueryExportResult = $bigqueryExportResult;
  }
  
  public function getBigqueryExportResult()
  {
    return $this->bigqueryExportResult;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityResultPostScanActionsResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityResultPostScanActionsResult');
