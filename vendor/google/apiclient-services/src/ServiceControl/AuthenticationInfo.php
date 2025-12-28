<?php


namespace Google\Service\ServiceControl;

class AuthenticationInfo extends \Google\Collection
{
  protected $collection_key = 'serviceAccountDelegationInfo';
  
  public $authoritySelector;
  
  public $loggableShortLivedCredential;
  protected $oauthInfoType = OAuthInfo::class;
  protected $oauthInfoDataType = '';
  
  public $principalEmail;
  
  public $principalSubject;
  protected $serviceAccountDelegationInfoType = ServiceAccountDelegationInfo::class;
  protected $serviceAccountDelegationInfoDataType = 'array';
  
  public $serviceAccountKeyName;
  protected $serviceDelegationHistoryType = ServiceDelegationHistory::class;
  protected $serviceDelegationHistoryDataType = '';
  
  public $thirdPartyPrincipal;

  
  public function setAuthoritySelector($authoritySelector)
  {
    $this->authoritySelector = $authoritySelector;
  }
  
  public function getAuthoritySelector()
  {
    return $this->authoritySelector;
  }
  
  public function setLoggableShortLivedCredential($loggableShortLivedCredential)
  {
    $this->loggableShortLivedCredential = $loggableShortLivedCredential;
  }
  
  public function getLoggableShortLivedCredential()
  {
    return $this->loggableShortLivedCredential;
  }
  
  public function setOauthInfo(OAuthInfo $oauthInfo)
  {
    $this->oauthInfo = $oauthInfo;
  }
  
  public function getOauthInfo()
  {
    return $this->oauthInfo;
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
  
  public function setServiceDelegationHistory(ServiceDelegationHistory $serviceDelegationHistory)
  {
    $this->serviceDelegationHistory = $serviceDelegationHistory;
  }
  
  public function getServiceDelegationHistory()
  {
    return $this->serviceDelegationHistory;
  }
  
  public function setThirdPartyPrincipal($thirdPartyPrincipal)
  {
    $this->thirdPartyPrincipal = $thirdPartyPrincipal;
  }
  
  public function getThirdPartyPrincipal()
  {
    return $this->thirdPartyPrincipal;
  }
}


class_alias(AuthenticationInfo::class, 'Google_Service_ServiceControl_AuthenticationInfo');
