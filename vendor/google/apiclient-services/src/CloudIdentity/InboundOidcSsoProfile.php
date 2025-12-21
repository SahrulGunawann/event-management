<?php


namespace Google\Service\CloudIdentity;

class InboundOidcSsoProfile extends \Google\Model
{
  
  public $customer;
  
  public $displayName;
  protected $idpConfigType = OidcIdpConfig::class;
  protected $idpConfigDataType = '';
  
  public $name;
  protected $rpConfigType = OidcRpConfig::class;
  protected $rpConfigDataType = '';

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIdpConfig(OidcIdpConfig $idpConfig)
  {
    $this->idpConfig = $idpConfig;
  }
  
  public function getIdpConfig()
  {
    return $this->idpConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRpConfig(OidcRpConfig $rpConfig)
  {
    $this->rpConfig = $rpConfig;
  }
  
  public function getRpConfig()
  {
    return $this->rpConfig;
  }
}


class_alias(InboundOidcSsoProfile::class, 'Google_Service_CloudIdentity_InboundOidcSsoProfile');
