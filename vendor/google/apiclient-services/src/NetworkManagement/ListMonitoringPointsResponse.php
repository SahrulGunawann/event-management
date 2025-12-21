<?php


namespace Google\Service\NetworkManagement;

class ListMonitoringPointsResponse extends \Google\Collection
{
  protected $collection_key = 'monitoringPoints';
  protected $monitoringPointsType = MonitoringPoint::class;
  protected $monitoringPointsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMonitoringPoints($monitoringPoints)
  {
    $this->monitoringPoints = $monitoringPoints;
  }
  
  public function getMonitoringPoints()
  {
    return $this->monitoringPoints;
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


class_alias(ListMonitoringPointsResponse::class, 'Google_Service_NetworkManagement_ListMonitoringPointsResponse');
