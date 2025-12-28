<?php


namespace Google\Service\ChromeUXReport;

class QueryResponse extends \Google\Model
{
  protected $recordType = Record::class;
  protected $recordDataType = '';
  protected $urlNormalizationDetailsType = UrlNormalization::class;
  protected $urlNormalizationDetailsDataType = '';

  
  public function setRecord(Record $record)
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


class_alias(QueryResponse::class, 'Google_Service_ChromeUXReport_QueryResponse');
