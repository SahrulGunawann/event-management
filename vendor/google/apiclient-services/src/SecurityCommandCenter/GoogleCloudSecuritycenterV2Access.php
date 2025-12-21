<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Access extends \Google\Collection
{
  protected $collection_key = 'serviceAccountDelegationInfo';
  
  public $callerIp;
  protected $callerIpGeoType = GoogleCloudSecuritycenterV2Geolocation::class;
  protected $callerIpGeoDataType = '';
  
  public $methodName;
  
  public $principalEmail;
  
  public $principalSubject;
  protected $serviceAccountDelegationInfoType = GoogleCloudSecuritycenterV2ServiceAccountDelegationInfo::class;
  protected $serviceAccountDelegationInfoDataType = 'array';
  
  public $serviceAccountKeyName;
  
  public $serviceName;
  
  public $userAgent;
  
  public $userAgentFamily;
  
  public $userName;

  
  public function setCallerIp($callerIp)
  {
    $this->callerIp = $callerIp;
  }
  
  public function getCallerIp()
  {
    return $this->callerIp;
  }
  
  public function setCallerIpGeo(GoogleCloudSecuritycenterV2Geolocation $callerIpGeo)
  {
    $this->callerIpGeo = $callerIpGeo;
  }
  
  public function getCallerIpGeo()
  {
    return $this->callerIpGeo;
  }
  
  public function setMethodName($methodName)
  {
    $this->methodName = $methodName;
  }
  
  public function getMethodName()
  {
    return $this->methodName;
  }
  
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
  
  public function setServiceAccountDelegationInfo($serviceAccountDelegationInfo)
  {
    $this->serviceAccountDelegationInfo = $serviceAccountDelegationInfo;
  }
  
  public function getServiceAccountDelegationInfo()
  {
    return $this->serviceAccountDelegationInfo;
  }
  
  public function setServiceAccountKeyName($serviceAccountKeyName)
  {
    $this->serviceAccountKeyName = $serviceAccountKeyName;
  }
  
  public function getServiceAccountKeyName()
  {
    return $this->serviceAccountKeyName;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
  
  public function setUserAgentFamily($userAgentFamily)
  {
    $this->userAgentFamily = $userAgentFamily;
  }
  
  public function getUserAgentFamily()
  {
    return $this->userAgentFamily;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(GoogleCloudSecuritycenterV2Access::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Access');
