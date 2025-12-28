<?php


namespace Google\Service\Networkconnectivity;

class RejectHubSpokeRequest extends \Google\Model
{
  
  public $details;
  
  public $requestId;
  
  public $spokeUri;

  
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
  
  public function setSpokeUri($spokeUri)
  {
    $this->spokeUri = $spokeUri;
  }
  
  public function getSpokeUri()
  {
    return $this->spokeUri;
  }
}


class_alias(RejectHubSpokeRequest::class, 'Google_Service_Networkconnectivity_RejectHubSpokeRequest');
