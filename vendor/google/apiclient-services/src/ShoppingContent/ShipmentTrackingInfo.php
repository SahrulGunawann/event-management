<?php


namespace Google\Service\ShoppingContent;

class ShipmentTrackingInfo extends \Google\Model
{
  
  public $carrier;
  
  public $trackingNumber;

  
  public function setCarrier($carrier)
  {
    $this->carrier = $carrier;
  }
  
  public function getCarrier()
  {
    return $this->carrier;
  }
  
  public function setTrackingNumber($trackingNumber)
  {
    $this->trackingNumber = $trackingNumber;
  }
  
  public function getTrackingNumber()
  {
    return $this->trackingNumber;
  }
}


class_alias(ShipmentTrackingInfo::class, 'Google_Service_ShoppingContent_ShipmentTrackingInfo');
