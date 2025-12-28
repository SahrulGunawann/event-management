<?php


namespace Google\Service\ChromeUXReport;

class QueryHistoryResponse extends \Google\Model
{
  protected $recordType = HistoryRecord::class;
  protected $recordDataType = '';
  protected $urlNormalizationDetailsType = UrlNormalization::class;
  protected $urlNormalizationDetailsDataType = '';

  
  public function setRecord(HistoryRecord $record)
  {
    $this->record = $record;
  }
  
  public function getRecord()
  {
    return $this->record;
  }
  
  public function setUrlNormalizationDetails(UrlNormalization $urlNormalizationDetails)
  {
    $this->urlNormalizationDetails = $urlNormalizationDetails;
  }
  
  public function getUrlNormalizationDetails()
  {
    return $this->urlNormalizationDetails;
  }
}


class_alias(QueryHistoryResponse::class, 'Google_Service_ChromeUXReport_QueryHistoryResponse');
