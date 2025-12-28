<?php


namespace Google\Service\GKEHub;

class Authority extends \Google\Model
{
  
  public $identityProvider;
  
  public $issuer;
  
  public $oidcJwks;
  
  public $workloadIdentityPool;

  
  public function setIdentityProvider($identityProvider)
  {
    $this->identityProvider = $identityProvider;
  }
  
  public function getIdentityProvider()
  {
    return $this->identityProvider;
  }
  
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  
  public function getIssuer()
  {
    return $this->issuer;
  }
  
  public function setOidcJwks($oidcJwks)
  {
    $this->oidcJwks = $oidcJwks;
  }
  
  public function getOidcJwks()
  {
    return $this->oidcJwks;
  }
  
  public function setWorkloadIdentityPool($workloadIdentityPool)
  {
    $this->workloadIdentityPool = $workloadIdentityPool;
  }
  
  public function getWorkloadIdentityPool()
  {
    return $this->workloadIdentityPool;
  }
}


class_alias(Authority::class, 'Google_Service_GKEHub_Authority');
