<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1APIMetadata extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $apiType = GoogleCloudApihubV1Api::class;
  protected $apiDataType = '';
  
  public $originalCreateTime;
  
  public $originalId;
  
  public $originalUpdateTime;
  protected $versionsType = GoogleCloudApihubV1VersionMetadata::class;
  protected $versionsDataType = 'array';

  
  public function setApi(GoogleCloudApihubV1Api $api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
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
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(GoogleCloudApihubV1APIMetadata::class, 'Google_Service_APIhub_GoogleCloudApihubV1APIMetadata');
