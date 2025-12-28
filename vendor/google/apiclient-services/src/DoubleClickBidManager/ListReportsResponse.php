<?php


namespace Google\Service\DoubleClickBidManager;

class ListReportsResponse extends \Google\Collection
{
  protected $collection_key = 'reports';
  
  public $nextPageToken;
  protected $reportsType = Report::class;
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


class_alias(ListReportsResponse::class, 'Google_Service_DoubleClickBidManager_ListReportsResponse');
