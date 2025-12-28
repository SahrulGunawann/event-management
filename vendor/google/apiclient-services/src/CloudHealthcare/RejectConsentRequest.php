<?php


namespace Google\Service\CloudHealthcare;

class RejectConsentRequest extends \Google\Model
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


class_alias(RejectConsentRequest::class, 'Google_Service_CloudHealthcare_RejectConsentRequest');
