<?php


namespace Google\Service\CloudHealthcare;

class RevokeConsentRequest extends \Google\Model
{
  
  public $consentArtifact;

  
  public function setConsentArtifact($consentArtifact)
  {
    $this->consentArtifact = $consentArtifact;
  }
  
  public function getConsentArtifact()
  {
    return $this->consentArtifact;
  }
}


class_alias(RevokeConsentRequest::class, 'Google_Service_CloudHealthcare_RevokeConsentRequest');
