<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1UpdateCmekConfigMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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


class_alias(GoogleCloudDiscoveryengineV1UpdateCmekConfigMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1UpdateCmekConfigMetadata');
