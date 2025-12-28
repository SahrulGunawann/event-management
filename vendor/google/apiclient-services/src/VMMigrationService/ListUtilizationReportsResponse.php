<?php


namespace Google\Service\VMMigrationService;

class ListUtilizationReportsResponse extends \Google\Collection
{
  protected $collection_key = 'utilizationReports';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $utilizationReportsType = UtilizationReport::class;
  protected $utilizationReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setUtilizationReports($utilizationReports)
  {
    $this->utilizationReports = $utilizationReports;
  }
  
  public function getUtilizationReports()
  {
    return $this->utilizationReports;
  }
}


class_alias(ListUtilizationReportsResponse::class, 'Google_Service_VMMigrationService_ListUtilizationReportsResponse');
