<?php


namespace Google\Service\Adsense;

class ListAlertsResponse extends \Google\Collection
{
  protected $collection_key = 'alerts';
  protected $alertsType = Alert::class;
  protected $alertsDataType = 'array';

  
  public function setAlerts($alerts)
  {
    $this->alerts = $alerts;
  }
  
  public function getAlerts()
  {
    return $this->alerts;
  }
}


class_alias(ListAlertsResponse::class, 'Google_Service_Adsense_ListAlertsResponse');
