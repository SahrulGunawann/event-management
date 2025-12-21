<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2CloudArmor extends \Google\Model
{
  protected $adaptiveProtectionType = GoogleCloudSecuritycenterV2AdaptiveProtection::class;
  protected $adaptiveProtectionDataType = '';
  protected $attackType = GoogleCloudSecuritycenterV2Attack::class;
  protected $attackDataType = '';
  
  public $duration;
  protected $requestsType = GoogleCloudSecuritycenterV2Requests::class;
  protected $requestsDataType = '';
  protected $securityPolicyType = GoogleCloudSecuritycenterV2SecurityPolicy::class;
  protected $securityPolicyDataType = '';
  
  public $threatVector;

  
  public function setAdaptiveProtection(GoogleCloudSecuritycenterV2AdaptiveProtection $adaptiveProtection)
  {
    $this->adaptiveProtection = $adaptiveProtection;
  }
  
  public function getAdaptiveProtection()
  {
    return $this->adaptiveProtection;
  }
  
  public function setAttack(GoogleCloudSecuritycenterV2Attack $attack)
  {
    $this->attack = $attack;
  }
  
  public function getAttack()
  {
    return $this->attack;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setRequests(GoogleCloudSecuritycenterV2Requests $requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
  
  public function setSecurityPolicy(GoogleCloudSecuritycenterV2SecurityPolicy $securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
  
  public function setThreatVector($threatVector)
  {
    $this->threatVector = $threatVector;
  }
  
  public function getThreatVector()
  {
    return $this->threatVector;
  }
}


class_alias(GoogleCloudSecuritycenterV2CloudArmor::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2CloudArmor');
