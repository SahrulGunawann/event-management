<?php


namespace Google\Service\Compute;

class SslPolicyReference extends \Google\Model
{
  
  public $sslPolicy;

  
  public function setSslPolicy($sslPolicy)
  {
    $this->sslPolicy = $sslPolicy;
  }
  
  public function getSslPolicy()
  {
    return $this->sslPolicy;
  }
}


class_alias(SslPolicyReference::class, 'Google_Service_Compute_SslPolicyReference');
