<?php


namespace Google\Service\CloudHealthcare;

class ApplyConsentsResponse extends \Google\Model
{
  
  public $affectedResources;
  
  public $consentApplyFailure;
  
  public $consentApplySuccess;
  
  public $failedResources;

  
  public function setAffectedResources($affectedResources)
  {
    $this->affectedResources = $affectedResources;
  }
  
  public function getAffectedResources()
  {
    return $this->affectedResources;
  }
  
  public function setConsentApplyFailure($consentApplyFailure)
  {
    $this->consentApplyFailure = $consentApplyFailure;
  }
  
  public function getConsentApplyFailure()
  {
    return $this->consentApplyFailure;
  }
  
  public function setConsentApplySuccess($consentApplySuccess)
  {
    $this->consentApplySuccess = $consentApplySuccess;
  }
  
  public function getConsentApplySuccess()
  {
    return $this->consentApplySuccess;
  }
  
  public function setFailedResources($failedResources)
  {
    $this->failedResources = $failedResources;
  }
  
  public function getFailedResources()
  {
    return $this->failedResources;
  }
}


class_alias(ApplyConsentsResponse::class, 'Google_Service_CloudHealthcare_ApplyConsentsResponse');
