<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1VersionMetadata extends \Google\Collection
{
  protected $collection_key = 'specs';
  protected $deploymentsType = GoogleCloudApihubV1DeploymentMetadata::class;
  protected $deploymentsDataType = 'array';
  
  public $originalCreateTime;
  
  public $originalId;
  
  public $originalUpdateTime;
  protected $specsType = GoogleCloudApihubV1SpecMetadata::class;
  protected $specsDataType = 'array';
  protected $versionType = GoogleCloudApihubV1Version::class;
  protected $versionDataType = '';

  
  public function setDeployments($deployments)
  {
    $this->deployments = $deployments;
  }
  
  public function getDeployments()
  {
    return $this->deployments;
  }
  
  public function setOriginalCreateTime($originalCreateTime)
  {
    $this->originalCreateTime = $originalCreateTime;
  }
  
  public function getOriginalCreateTime()
  {
    return $this->originalCreateTime;
  }
  
  public function setOriginalId($originalId)
  {
    $this->originalId = $originalId;
  }
  
  public function getOriginalId()
  {
    return $this->originalId;
  }
  
  public function setOriginalUpdateTime($originalUpdateTime)
  {
    $this->originalUpdateTime = $originalUpdateTime;
  }
  
  public function getOriginalUpdateTime()
  {
    return $this->originalUpdateTime;
  }
  
  public function setSpecs($specs)
  {
    $this->specs = $specs;
  }
  
  public function getSpecs()
  {
    return $this->specs;
  }
  
  public function setVersion(GoogleCloudApihubV1Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudApihubV1VersionMetadata::class, 'Google_Service_APIhub_GoogleCloudApihubV1VersionMetadata');
