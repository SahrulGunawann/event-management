<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMoveDeviceRequest extends \Google\Model
{
  
  public $destination;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
}


class_alias(SasPortalMoveDeviceRequest::class, 'Google_Service_SASPortalTesting_SasPortalMoveDeviceRequest');
