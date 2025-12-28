<?php


namespace Google\Service\Monitoring;

class ListAlertsResponse extends \Google\Collection
{
  protected $collection_key = 'alerts';
  protected $alertsType = Alert::class;
  protected $alertsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setAlerts($alerts)
  {
    $this->alerts = $alerts;
  }
  
  public function getAlerts()
  {
    return $this->alerts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListAlertsResponse::class, 'Google_Service_Monitoring_ListAlertsResponse');
