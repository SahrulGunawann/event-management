<?php


namespace Google\Service\GKEHub;

class IdentityServiceSamlConfig extends \Google\Collection
{
  protected $collection_key = 'identityProviderCertificates';
  
  public $attributeMapping;
  
  public $groupPrefix;
  
  public $groupsAttribute;
  
  public $identityProviderCertificates;
  
  public $identityProviderId;
  
  public $identityProviderSsoUri;
  
  public $userAttribute;
  
  public $userPrefix;

  
  public function setAttributeMapping($attributeMapping)
  {
    $this->attributeMapping = $attributeMapping;
  }
  
  public function getAttributeMapping()
  {
    return $this->attributeMapping;
  }
  
  public function setGroupPrefix($groupPrefix)
  {
    $this->groupPrefix = $groupPrefix;
  }
  
  public function getGroupPrefix()
  {
    return $this->groupPrefix;
  }
  
  public function setGroupsAttribute($groupsAttribute)
  {
    $this->groupsAttribute = $groupsAttribute;
  }
  
  public function getGroupsAttribute()
  {
    return $this->groupsAttribute;
  }
  
  public function setIdentityProviderCertificates($identityProviderCertificates)
  {
    $this->identityProviderCertificates = $identityProviderCertificates;
  }
  
  public function getIdentityProviderCertificates()
  {
    return $this->identityProviderCertificates;
  }
  
  public function setIdentityProviderId($identityProviderId)
  {
    $this->identityProviderId = $identityProviderId;
  }
  
  public function getIdentityProviderId()
  {
    return $this->identityProviderId;
  }
  
  public function setIdentityProviderSsoUri($identityProviderSsoUri)
  {
    $this->identityProviderSsoUri = $identityProviderSsoUri;
  }
  
  public function getIdentityProviderSsoUri()
  {
    return $this->identityProviderSsoUri;
  }
  
  public function setUserAttribute($userAttribute)
  {
    $this->userAttribute = $userAttribute;
  }
  
  public function getUserAttribute()
  {
    return $this->userAttribute;
  }
  
  public function setUserPrefix($userPrefix)
  {
    $this->userPrefix = $userPrefix;
  }
  
  public function getUserPrefix()
  {
    return $this->userPrefix;
  }
}


class_alias(IdentityServiceSamlConfig::class, 'Google_Service_GKEHub_IdentityServiceSamlConfig');
