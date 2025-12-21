<?php


namespace Google\Service\Sasportal;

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


class_alias(SasPortalMoveDeviceRequest::class, 'Google_Service_Sasportal_SasPortalMoveDeviceRequest');
