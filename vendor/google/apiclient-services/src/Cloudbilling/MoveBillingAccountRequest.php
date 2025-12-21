<?php


namespace Google\Service\Cloudbilling;

class MoveBillingAccountRequest extends \Google\Model
{
  
  public $destinationParent;

  
  public function setDestinationParent($destinationParent)
  {
    $this->destinationParent = $destinationParent;
  }
  
  public function getDestinationParent()
  {
    return $this->destinationParent;
  }
}


class_alias(MoveBillingAccountRequest::class, 'Google_Service_Cloudbilling_MoveBillingAccountRequest');
