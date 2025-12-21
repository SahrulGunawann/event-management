<?php


namespace Google\Service\ShoppingContent;

class ReturnShippingLabel extends \Google\Model
{
  
  public $carrier;
  
  public $labelUri;
  
  public $trackingId;

  
  public function setCarrier($carrier)
  {
    $this->carrier = $carrier;
  }
  
  public function getCarrier()
  {
    return $this->carrier;
  }
  
  public function setLabelUri($labelUri)
  {
    $this->labelUri = $labelUri;
  }
  
  public function getLabelUri()
  {
    return $this->labelUri;
  }
  
  public function setTrackingId($trackingId)
  {
    $this->trackingId = $trackingId;
  }
  
  public function getTrackingId()
  {
    return $this->trackingId;
  }
}


class_alias(ReturnShippingLabel::class, 'Google_Service_ShoppingContent_ReturnShippingLabel');
