<?php


namespace Google\Service\CloudHealthcare;

class ApplyAdminConsentsResponse extends \Google\Model
{
  
  public $affectedResources;
  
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


class_alias(ApplyAdminConsentsResponse::class, 'Google_Service_CloudHealthcare_ApplyAdminConsentsResponse');
