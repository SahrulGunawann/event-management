<?php


namespace Google\Service\CloudIdentity;

class InboundSamlSsoProfile extends \Google\Model
{
  
  public $customer;
  
  public $displayName;
  protected $idpConfigType = SamlIdpConfig::class;
  protected $idpConfigDataType = '';
  
  public $name;
  protected $spConfigType = SamlSpConfig::class;
  protected $spConfigDataType = '';

  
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
  
  public function setIdpConfig(SamlIdpConfig $idpConfig)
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
  
  public function setSpConfig(SamlSpConfig $spConfig)
  {
    $this->spConfig = $spConfig;
  }
  
  public function getSpConfig()
  {
    return $this->spConfig;
  }
}


class_alias(InboundSamlSsoProfile::class, 'Google_Service_CloudIdentity_InboundSamlSsoProfile');
