<?php


namespace Google\Service\AlertCenter;

class ListAlertsResponse extends \Google\Collection
{
  protected $collection_key = 'alerts';
  protected $alertsType = Alert::class;
  protected $alertsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListAlertsResponse::class, 'Google_Service_AlertCenter_ListAlertsResponse');
