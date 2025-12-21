<?php


namespace Google\Service\GKEHub;

class IdentityServiceAuthMethod extends \Google\Model
{
  protected $azureadConfigType = IdentityServiceAzureADConfig::class;
  protected $azureadConfigDataType = '';
  protected $googleConfigType = IdentityServiceGoogleConfig::class;
  protected $googleConfigDataType = '';
  protected $ldapConfigType = IdentityServiceLdapConfig::class;
  protected $ldapConfigDataType = '';
  
  public $name;
  protected $oidcConfigType = IdentityServiceOidcConfig::class;
  protected $oidcConfigDataType = '';
  
  public $proxy;
  protected $samlConfigType = IdentityServiceSamlConfig::class;
  protected $samlConfigDataType = '';

  
  public function setAzureadConfig(IdentityServiceAzureADConfig $azureadConfig)
  {
    $this->azureadConfig = $azureadConfig;
  }
  
  public function getAzureadConfig()
  {
    return $this->azureadConfig;
  }
  
  public function setGoogleConfig(IdentityServiceGoogleConfig $googleConfig)
  {
    $this->googleConfig = $googleConfig;
  }
  
  public function getGoogleConfig()
  {
    return $this->googleConfig;
  }
  
  public function setLdapConfig(IdentityServiceLdapConfig $ldapConfig)
  {
    $this->ldapConfig = $ldapConfig;
  }
  
  public function getLdapConfig()
  {
    return $this->ldapConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOidcConfig(IdentityServiceOidcConfig $oidcConfig)
  {
    $this->oidcConfig = $oidcConfig;
  }
  
  public function getOidcConfig()
  {
    return $this->oidcConfig;
  }
  
  public function setProxy($proxy)
  {
    $this->proxy = $proxy;
  }
  
  public function getProxy()
  {
    return $this->proxy;
  }
  
  public function setSamlConfig(IdentityServiceSamlConfig $samlConfig)
  {
    $this->samlConfig = $samlConfig;
  }
  
  public function getSamlConfig()
  {
    return $this->samlConfig;
  }
}


class_alias(IdentityServiceAuthMethod::class, 'Google_Service_GKEHub_IdentityServiceAuthMethod');
