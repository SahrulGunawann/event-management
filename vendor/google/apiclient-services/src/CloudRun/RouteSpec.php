<?php


namespace Google\Service\CloudRun;

class RouteSpec extends \Google\Collection
{
  protected $collection_key = 'traffic';
  protected $trafficType = TrafficTarget::class;
  protected $trafficDataType = 'array';

  
  public function setTraffic($traffic)
  {
    $this->traffic = $traffic;
  }
  
  public function getTraffic()
  {
    return $this->traffic;
  }
}


class_alias(RouteSpec::class, 'Google_Service_CloudRun_RouteSpec');
