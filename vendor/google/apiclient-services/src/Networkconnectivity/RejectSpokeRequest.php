<?php


namespace Google\Service\Networkconnectivity;

class RejectSpokeRequest extends \Google\Model
{
  
  public $details;
  
  public $requestId;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RejectSpokeRequest::class, 'Google_Service_Networkconnectivity_RejectSpokeRequest');
