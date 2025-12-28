<?php


namespace Google\Service\Networkconnectivity;

class AcceptHubSpokeRequest extends \Google\Model
{
  
  public $requestId;
  
  public $spokeUri;

  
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


class_alias(AcceptHubSpokeRequest::class, 'Google_Service_Networkconnectivity_AcceptHubSpokeRequest');
