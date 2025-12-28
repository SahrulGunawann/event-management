<?php


namespace Google\Service\AndroidEnterprise;

class Enterprise extends \Google\Collection
{
  
  public const ENTERPRISE_TYPE_enterpriseTypeUnspecified = 'enterpriseTypeUnspecified';
  
  public const ENTERPRISE_TYPE_managedGoogleDomain = 'managedGoogleDomain';
  
  public const ENTERPRISE_TYPE_managedGooglePlayAccountsEnterprise = 'managedGooglePlayAccountsEnterprise';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_managedGoogleDomainTypeUnspecified = 'managedGoogleDomainTypeUnspecified';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_typeTeam = 'typeTeam';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_typeDomain = 'typeDomain';
  protected $collection_key = 'administrator';
  protected $administratorType = Administrator::class;
  protected $administratorDataType = 'array';
  
  public $enterpriseType;
  protected $googleAuthenticationSettingsType = GoogleAuthenticationSettings::class;
  protected $googleAuthenticationSettingsDataType = '';
  
  public $id;
  
  public $managedGoogleDomainType;
  
  public $name;
  
  public $primaryDomain;

  
  public function setAdministrator($administrator)
  {
    $this->administrator = $administrator;
  }
  
  public function getAdministrator()
  {
    return $this->administrator;
  }
  
  public function setEnterpriseType($enterpriseType)
  {
    $this->enterpriseType = $enterpriseType;
  }
  
  public function getEnterpriseType()
  {
    return $this->enterpriseType;
  }
  
  public function setGoogleAuthenticationSettings(GoogleAuthenticationSettings $googleAuthenticationSettings)
  {
    $this->googleAuthenticationSettings = $googleAuthenticationSettings;
  }
  
  public function getGoogleAuthenticationSettings()
  {
    return $this->googleAuthenticationSettings;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setManagedGoogleDomainType($managedGoogleDomainType)
  {
    $this->managedGoogleDomainType = $managedGoogleDomainType;
  }
  
  public function getManagedGoogleDomainType()
  {
    return $this->managedGoogleDomainType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryDomain($primaryDomain)
  {
    $this->primaryDomain = $primaryDomain;
  }
  
  public function getPrimaryDomain()
  {
    return $this->primaryDomain;
  }
}


class_alias(Enterprise::class, 'Google_Service_AndroidEnterprise_Enterprise');
