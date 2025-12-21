<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Resource extends \Google\Model
{
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_GOOGLE_CLOUD_PLATFORM = 'GOOGLE_CLOUD_PLATFORM';
  
  public const CLOUD_PROVIDER_AMAZON_WEB_SERVICES = 'AMAZON_WEB_SERVICES';
  
  public const CLOUD_PROVIDER_MICROSOFT_AZURE = 'MICROSOFT_AZURE';
  protected $applicationType = GoogleCloudSecuritycenterV2ResourceApplication::class;
  protected $applicationDataType = '';
  protected $awsMetadataType = GoogleCloudSecuritycenterV2AwsMetadata::class;
  protected $awsMetadataDataType = '';
  protected $azureMetadataType = GoogleCloudSecuritycenterV2AzureMetadata::class;
  protected $azureMetadataDataType = '';
  
  public $cloudProvider;
  
  public $displayName;
  protected $gcpMetadataType = GcpMetadata::class;
  protected $gcpMetadataDataType = '';
  
  public $location;
  
  public $name;
  protected $resourcePathType = GoogleCloudSecuritycenterV2ResourcePath::class;
  protected $resourcePathDataType = '';
  
  public $resourcePathString;
  
  public $service;
  
  public $type;

  
  public function setApplication(GoogleCloudSecuritycenterV2ResourceApplication $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setAwsMetadata(GoogleCloudSecuritycenterV2AwsMetadata $awsMetadata)
  {
    $this->awsMetadata = $awsMetadata;
  }
  
  public function getAwsMetadata()
  {
    return $this->awsMetadata;
  }
  
  public function setAzureMetadata(GoogleCloudSecuritycenterV2AzureMetadata $azureMetadata)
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
  
  public function setGcpMetadata(GcpMetadata $gcpMetadata)
  {
    $this->gcpMetadata = $gcpMetadata;
  }
  
  public function getGcpMetadata()
  {
    return $this->gcpMetadata;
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
  
  public function setResourcePath(GoogleCloudSecuritycenterV2ResourcePath $resourcePath)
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


class_alias(GoogleCloudSecuritycenterV2Resource::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Resource');
