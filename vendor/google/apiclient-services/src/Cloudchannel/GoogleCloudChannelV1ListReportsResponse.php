<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListReportsResponse extends \Google\Collection
{
  protected $collection_key = 'reports';
  
  public $nextPageToken;
  protected $reportsType = GoogleCloudChannelV1Report::class;
  protected $reportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReports($reports)
  {
    $this->reports = $reports;
  }
  
  public function getReports()
  {
    return $this->reports;
  }
}


class_alias(GoogleCloudChannelV1ListReportsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListReportsResponse');
