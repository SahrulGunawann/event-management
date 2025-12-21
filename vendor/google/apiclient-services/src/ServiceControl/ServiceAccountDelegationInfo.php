<?php


namespace Google\Service\ServiceControl;

class ServiceAccountDelegationInfo extends \Google\Model
{
  protected $firstPartyPrincipalType = FirstPartyPrincipal::class;
  protected $firstPartyPrincipalDataType = '';
  
  public $principalSubject;
  protected $thirdPartyPrincipalType = ThirdPartyPrincipal::class;
  protected $thirdPartyPrincipalDataType = '';

  
  public function setFirstPartyPrincipal(FirstPartyPrincipal $firstPartyPrincipal)
  {
    $this->firstPartyPrincipal = $firstPartyPrincipal;
  }
  
  public function getFirstPartyPrincipal()
  {
    return $this->firstPartyPrincipal;
  }
  
  public function setPrincipalSubject($principalSubject)
  {
    $this->principalSubject = $principalSubject;
  }
  
  public function getPrincipalSubject()
  {
    return $this->principalSubject;
  }
  
  public function setThirdPartyPrincipal(ThirdPartyPrincipal $thirdPartyPrincipal)
  {
    $this->thirdPartyPrincipal = $thirdPartyPrincipal;
  }
  
  public function getThirdPartyPrincipal()
  {
    return $this->thirdPartyPrincipal;
  }
}


class_alias(ServiceAccountDelegationInfo::class, 'Google_Service_ServiceControl_ServiceAccountDelegationInfo');
