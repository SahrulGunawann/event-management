<?php


namespace Google\Service\NetworkServices;

class HttpRouteRequestMirrorPolicy extends \Google\Model
{
  protected $destinationType = HttpRouteDestination::class;
  protected $destinationDataType = '';
  
  public $mirrorPercent;

  
  public function setDestination(HttpRouteDestination $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setMirrorPercent($mirrorPercent)
  {
    $this->mirrorPercent = $mirrorPercent;
  }
  
  public function getMirrorPercent()
  {
    return $this->mirrorPercent;
  }
}


class_alias(HttpRouteRequestMirrorPolicy::class, 'Google_Service_NetworkServices_HttpRouteRequestMirrorPolicy');
