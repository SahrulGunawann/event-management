<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ServiceAccountDelegationInfo extends \Google\Model
{
  
  public $principalEmail;
  
  public $principalSubject;

  
  public function setPrincipalEmail($principalEmail)
  {
    $this->principalEmail = $principalEmail;
  }
  
  public function getPrincipalEmail()
  {
    return $this->principalEmail;
  }
  
  public function setPrincipalSubject($principalSubject)
  {
    $this->principalSubject = $principalSubject;
  }
  
  public function getPrincipalSubject()
  {
    return $this->principalSubject;
  }
}


class_alias(GoogleCloudSecuritycenterV2ServiceAccountDelegationInfo::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ServiceAccountDelegationInfo');
