<?php


namespace Google\Service\Networkconnectivity;

class RejectSpokeUpdateRequest extends \Google\Model
{
  
  public $details;
  
  public $requestId;
  
  public $spokeEtag;
  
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


class_alias(RejectSpokeUpdateRequest::class, 'Google_Service_Networkconnectivity_RejectSpokeUpdateRequest');
