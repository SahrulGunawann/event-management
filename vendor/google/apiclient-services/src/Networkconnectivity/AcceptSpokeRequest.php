<?php


namespace Google\Service\Networkconnectivity;

class AcceptSpokeRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(AcceptSpokeRequest::class, 'Google_Service_Networkconnectivity_AcceptSpokeRequest');
