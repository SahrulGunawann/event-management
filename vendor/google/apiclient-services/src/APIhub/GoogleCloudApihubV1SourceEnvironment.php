<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SourceEnvironment extends \Google\Model
{
  
  public $createTime;
  
  public $sourceEnvironment;
  
  public $sourceEnvironmentUri;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setSourceEnvironment($sourceEnvironment)
  {
    $this->sourceEnvironment = $sourceEnvironment;
  }
  
  public function getSourceEnvironment()
  {
    return $this->sourceEnvironment;
  }
  
  public function setSourceEnvironmentUri($sourceEnvironmentUri)
  {
    $this->sourceEnvironmentUri = $sourceEnvironmentUri;
  }
  
  public function getSourceEnvironmentUri()
  {
    return $this->sourceEnvironmentUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1SourceEnvironment::class, 'Google_Service_APIhub_GoogleCloudApihubV1SourceEnvironment');
