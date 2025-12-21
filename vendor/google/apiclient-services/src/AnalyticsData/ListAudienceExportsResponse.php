<?php


namespace Google\Service\AnalyticsData;

class ListAudienceExportsResponse extends \Google\Collection
{
  protected $collection_key = 'audienceExports';
  protected $audienceExportsType = AudienceExport::class;
  protected $audienceExportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAudienceExports($audienceExports)
  {
    $this->audienceExports = $audienceExports;
  }
  
  public function getAudienceExports()
  {
    return $this->audienceExports;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAudienceExportsResponse::class, 'Google_Service_AnalyticsData_ListAudienceExportsResponse');
