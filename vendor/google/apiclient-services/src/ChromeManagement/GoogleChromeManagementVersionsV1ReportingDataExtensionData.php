<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ReportingDataExtensionData extends \Google\Collection
{
  
  public const EXTENSION_TYPE_EXTENSION_TYPE_UNSPECIFIED = 'EXTENSION_TYPE_UNSPECIFIED';
  
  public const EXTENSION_TYPE_EXTENSION = 'EXTENSION';
  
  public const EXTENSION_TYPE_APP = 'APP';
  
  public const EXTENSION_TYPE_THEME = 'THEME';
  
  public const EXTENSION_TYPE_HOSTED_APP = 'HOSTED_APP';
  
  public const INSTALLATION_TYPE_INSTALLATION_TYPE_UNSPECIFIED = 'INSTALLATION_TYPE_UNSPECIFIED';
  
  public const INSTALLATION_TYPE_MULTIPLE = 'MULTIPLE';
  
  public const INSTALLATION_TYPE_NORMAL = 'NORMAL';
  
  public const INSTALLATION_TYPE_ADMIN = 'ADMIN';
  
  public const INSTALLATION_TYPE_DEVELOPMENT = 'DEVELOPMENT';
  
  public const INSTALLATION_TYPE_SIDELOAD = 'SIDELOAD';
  
  public const INSTALLATION_TYPE_OTHER = 'OTHER';
  protected $collection_key = 'permissions';
  
  public $description;
  
  public $extensionId;
  
  public $extensionType;
  
  public $homepageUri;
  
  public $installationType;
  
  public $isDisabled;
  
  public $isWebstoreExtension;
  
  public $manifestVersion;
  
  public $name;
  
  public $permissions;
  
  public $version;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExtensionId($extensionId)
  {
    $this->extensionId = $extensionId;
  }
  
  public function getExtensionId()
  {
    return $this->extensionId;
  }
  
  public function setExtensionType($extensionType)
  {
    $this->extensionType = $extensionType;
  }
  
  public function getExtensionType()
  {
    return $this->extensionType;
  }
  
  public function setHomepageUri($homepageUri)
  {
    $this->homepageUri = $homepageUri;
  }
  
  public function getHomepageUri()
  {
    return $this->homepageUri;
  }
  
  public function setInstallationType($installationType)
  {
    $this->installationType = $installationType;
  }
  
  public function getInstallationType()
  {
    return $this->installationType;
  }
  
  public function setIsDisabled($isDisabled)
  {
    $this->isDisabled = $isDisabled;
  }
  
  public function getIsDisabled()
  {
    return $this->isDisabled;
  }
  
  public function setIsWebstoreExtension($isWebstoreExtension)
  {
    $this->isWebstoreExtension = $isWebstoreExtension;
  }
  
  public function getIsWebstoreExtension()
  {
    return $this->isWebstoreExtension;
  }
  
  public function setManifestVersion($manifestVersion)
  {
    $this->manifestVersion = $manifestVersion;
  }
  
  public function getManifestVersion()
  {
    return $this->manifestVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleChromeManagementVersionsV1ReportingDataExtensionData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ReportingDataExtensionData');
