<?php


namespace Google\Service\SecurityCommandCenter;

class Simulation extends \Google\Collection
{
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_GOOGLE_CLOUD_PLATFORM = 'GOOGLE_CLOUD_PLATFORM';
  
  public const CLOUD_PROVIDER_AMAZON_WEB_SERVICES = 'AMAZON_WEB_SERVICES';
  
  public const CLOUD_PROVIDER_MICROSOFT_AZURE = 'MICROSOFT_AZURE';
  protected $collection_key = 'resourceValueConfigsMetadata';
  
  public $cloudProvider;
  
  public $createTime;
  
  public $name;
  protected $resourceValueConfigsMetadataType = ResourceValueConfigMetadata::class;
  protected $resourceValueConfigsMetadataDataType = 'array';

  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceValueConfigsMetadata($resourceValueConfigsMetadata)
  {
    $this->resourceValueConfigsMetadata = $resourceValueConfigsMetadata;
  }
  
  public function getResourceValueConfigsMetadata()
  {
    return $this->resourceValueConfigsMetadata;
  }
}


class_alias(Simulation::class, 'Google_Service_SecurityCommandCenter_Simulation');
