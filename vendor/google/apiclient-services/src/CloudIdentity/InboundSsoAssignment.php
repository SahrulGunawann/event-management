<?php


namespace Google\Service\CloudIdentity;

class InboundSsoAssignment extends \Google\Model
{
  
  public const SSO_MODE_SSO_MODE_UNSPECIFIED = 'SSO_MODE_UNSPECIFIED';
  
  public const SSO_MODE_SSO_OFF = 'SSO_OFF';
  
  public const SSO_MODE_SAML_SSO = 'SAML_SSO';
  
  public const SSO_MODE_OIDC_SSO = 'OIDC_SSO';
  
  public const SSO_MODE_DOMAIN_WIDE_SAML_IF_ENABLED = 'DOMAIN_WIDE_SAML_IF_ENABLED';
  
  public $customer;
  
  public $name;
  protected $oidcSsoInfoType = OidcSsoInfo::class;
  protected $oidcSsoInfoDataType = '';
  
  public $rank;
  protected $samlSsoInfoType = SamlSsoInfo::class;
  protected $samlSsoInfoDataType = '';
  protected $signInBehaviorType = SignInBehavior::class;
  protected $signInBehaviorDataType = '';
  
  public $ssoMode;
  
  public $targetGroup;
  
  public $targetOrgUnit;

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOidcSsoInfo(OidcSsoInfo $oidcSsoInfo)
  {
    $this->oidcSsoInfo = $oidcSsoInfo;
  }
  
  public function getOidcSsoInfo()
  {
    return $this->oidcSsoInfo;
  }
  
  public function setRank($rank)
  {
    $this->rank = $rank;
  }
  
  public function getRank()
  {
    return $this->rank;
  }
  
  public function setSamlSsoInfo(SamlSsoInfo $samlSsoInfo)
  {
    $this->samlSsoInfo = $samlSsoInfo;
  }
  
  public function getSamlSsoInfo()
  {
    return $this->samlSsoInfo;
  }
  
  public function setSignInBehavior(SignInBehavior $signInBehavior)
  {
    $this->signInBehavior = $signInBehavior;
  }
  
  public function getSignInBehavior()
  {
    return $this->signInBehavior;
  }
  
  public function setSsoMode($ssoMode)
  {
    $this->ssoMode = $ssoMode;
  }
  
  public function getSsoMode()
  {
    return $this->ssoMode;
  }
  
  public function setTargetGroup($targetGroup)
  {
    $this->targetGroup = $targetGroup;
  }
  
  public function getTargetGroup()
  {
    return $this->targetGroup;
  }
  
  public function setTargetOrgUnit($targetOrgUnit)
  {
    $this->targetOrgUnit = $targetOrgUnit;
  }
  
  public function getTargetOrgUnit()
  {
    return $this->targetOrgUnit;
  }
}


class_alias(InboundSsoAssignment::class, 'Google_Service_CloudIdentity_InboundSsoAssignment');
