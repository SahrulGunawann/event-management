<?php


namespace Google\Service\MigrationCenterAPI;

class ListReportsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $reportsType = Report::class;
  protected $reportsDataType = 'array';
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListReportsResponse::class, 'Google_Service_MigrationCenterAPI_ListReportsResponse');
