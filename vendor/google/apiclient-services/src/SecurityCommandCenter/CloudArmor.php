<?php


namespace Google\Service\SecurityCommandCenter;

class CloudArmor extends \Google\Model
{
  protected $adaptiveProtectionType = AdaptiveProtection::class;
  protected $adaptiveProtectionDataType = '';
  protected $attackType = Attack::class;
  protected $attackDataType = '';
  
  public $duration;
  protected $requestsType = Requests::class;
  protected $requestsDataType = '';
  protected $securityPolicyType = SecurityPolicy::class;
  protected $securityPolicyDataType = '';
  
  public $threatVector;

  
  public function setAdaptiveProtection(AdaptiveProtection $adaptiveProtection)
  {
    $this->adaptiveProtection = $adaptiveProtection;
  }
  
  public function getAdaptiveProtection()
  {
    return $this->adaptiveProtection;
  }
  
  public function setAttack(Attack $attack)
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
  
  public function setRequests(Requests $requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
  
  public function setSecurityPolicy(SecurityPolicy $securityPolicy)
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


class_alias(CloudArmor::class, 'Google_Service_SecurityCommandCenter_CloudArmor');
