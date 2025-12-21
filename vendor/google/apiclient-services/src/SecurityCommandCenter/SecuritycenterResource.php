<?php


namespace Google\Service\SecurityCommandCenter;

class SecuritycenterResource extends \Google\Collection
{
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_GOOGLE_CLOUD_PLATFORM = 'GOOGLE_CLOUD_PLATFORM';
  
  public const CLOUD_PROVIDER_AMAZON_WEB_SERVICES = 'AMAZON_WEB_SERVICES';
  
  public const CLOUD_PROVIDER_MICROSOFT_AZURE = 'MICROSOFT_AZURE';
  protected $collection_key = 'folders';
  protected $applicationType = GoogleCloudSecuritycenterV1ResourceApplication::class;
  protected $applicationDataType = '';
  protected $awsMetadataType = AwsMetadata::class;
  protected $awsMetadataDataType = '';
  protected $azureMetadataType = AzureMetadata::class;
  protected $azureMetadataDataType = '';
  
  public $cloudProvider;
  
  public $displayName;
  protected $foldersType = Folder::class;
  protected $foldersDataType = 'array';
  
  public $location;
  
  public $name;
  
  public $organization;
  
  public $parentDisplayName;
  
  public $parentName;
  
  public $projectDisplayName;
  
  public $projectName;
  protected $resourcePathType = ResourcePath::class;
  protected $resourcePathDataType = '';
  
  public $resourcePathString;
  
  public $service;
  
  public $type;

  
  public function setApplication(GoogleCloudSecuritycenterV1ResourceApplication $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setAwsMetadata(AwsMetadata $awsMetadata)
  {
    $this->awsMetadata = $awsMetadata;
  }
  
  public function getAwsMetadata()
  {
    return $this->awsMetadata;
  }
  
  public function setAzureMetadata(AzureMetadata $azureMetadata)
  {
    $this->azureMetadata = $azureMetadata;
  }
  
  public function getAzureMetadata()
  {
    return $this->azureMetadata;
  }
  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setParentDisplayName($parentDisplayName)
  {
    $this->parentDisplayName = $parentDisplayName;
  }
  
  public function getParentDisplayName()
  {
    return $this->parentDisplayName;
  }
  
  public function setParentName($parentName)
  {
    $this->parentName = $parentName;
  }
  
  public function getParentName()
  {
    return $this->parentName;
  }
  
  public function setProjectDisplayName($projectDisplayName)
  {
    $this->projectDisplayName = $projectDisplayName;
  }
  
  public function getProjectDisplayName()
  {
    return $this->projectDisplayName;
  }
  
  public function setProjectName($projectName)
  {
    $this->projectName = $projectName;
  }
  
  public function getProjectName()
  {
    return $this->projectName;
  }
  
  public function setResourcePath(ResourcePath $resourcePath)
  {
    $this->resourcePath = $resourcePath;
  }
  
  public function getResourcePath()
  {
    return $this->resourcePath;
  }
  
  public function setResourcePathString($resourcePathString)
  {
    $this->resourcePathString = $resourcePathString;
  }
  
  public function getResourcePathString()
  {
    return $this->resourcePathString;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SecuritycenterResource::class, 'Google_Service_SecurityCommandCenter_SecuritycenterResource');
