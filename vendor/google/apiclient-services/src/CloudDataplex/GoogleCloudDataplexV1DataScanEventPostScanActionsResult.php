<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanEventPostScanActionsResult extends \Google\Model
{
  protected $bigqueryExportResultType = GoogleCloudDataplexV1DataScanEventPostScanActionsResultBigQueryExportResult::class;
  protected $bigqueryExportResultDataType = '';

  
  public function setBigqueryExportResult(GoogleCloudDataplexV1DataScanEventPostScanActionsResultBigQueryExportResult $bigqueryExportResult)
  {
    $this->bigqueryExportResult = $bigqueryExportResult;
  }
  
  public function getBigqueryExportResult()
  {
    return $this->bigqueryExportResult;
  }
}


class_alias(GoogleCloudDataplexV1DataScanEventPostScanActionsResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanEventPostScanActionsResult');
