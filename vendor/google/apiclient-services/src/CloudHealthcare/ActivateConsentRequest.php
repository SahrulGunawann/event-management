<?php


namespace Google\Service\CloudHealthcare;

class ActivateConsentRequest extends \Google\Model
{
  
  public $consentArtifact;
  
  public $expireTime;
  
  public $ttl;

  
  public function setConsentArtifact($consentArtifact)
  {
    $this->consentArtifact = $consentArtifact;
  }
  
  public function getConsentArtifact()
  {
    return $this->consentArtifact;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(ActivateConsentRequest::class, 'Google_Service_CloudHealthcare_ActivateConsentRequest');
