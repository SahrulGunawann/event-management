<?php


namespace Google\Service\Networkconnectivity;

class AcceptSpokeUpdateRequest extends \Google\Model
{
  
  public $requestId;
  
  public $spokeEtag;
  
  public $spokeUri;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setSpokeEtag($spokeEtag)
  {
    $this->spokeEtag = $spokeEtag;
  }
  
  public function getSpokeEtag()
  {
    return $this->spokeEtag;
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


class_alias(AcceptSpokeUpdateRequest::class, 'Google_Service_Networkconnectivity_AcceptSpokeUpdateRequest');
