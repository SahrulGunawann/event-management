<?php


namespace Google\Service\FirebaseDataConnect;

class Impersonation extends \Google\Model
{
  
  public $authClaims;
  
  public $includeDebugDetails;
  
  public $unauthenticated;

  
  public function setAuthClaims($authClaims)
  {
    $this->authClaims = $authClaims;
  }
  
  public function getAuthClaims()
  {
    return $this->authClaims;
  }
  
  public function setIncludeDebugDetails($includeDebugDetails)
  {
    $this->includeDebugDetails = $includeDebugDetails;
  }
  
  public function getIncludeDebugDetails()
  {
    return $this->includeDebugDetails;
  }
  
  public function setUnauthenticated($unauthenticated)
  {
    $this->unauthenticated = $unauthenticated;
  }
  
  public function getUnauthenticated()
  {
    return $this->unauthenticated;
  }
}


class_alias(Impersonation::class, 'Google_Service_FirebaseDataConnect_Impersonation');
