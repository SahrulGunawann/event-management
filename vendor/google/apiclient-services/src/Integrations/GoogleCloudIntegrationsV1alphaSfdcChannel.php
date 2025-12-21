<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSfdcChannel extends \Google\Model
{
  
  public $channelTopic;
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  
  public $displayName;
  
  public $isActive;
  
  public $lastReplayId;
  
  public $name;
  
  public $updateTime;

  
  public function setChannelTopic($channelTopic)
  {
    $this->channelTopic = $channelTopic;
  }
  
  public function getChannelTopic()
  {
    return $this->channelTopic;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
  
  public function setLastReplayId($lastReplayId)
  {
    $this->lastReplayId = $lastReplayId;
  }
  
  public function getLastReplayId()
  {
    return $this->lastReplayId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudIntegrationsV1alphaSfdcChannel::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSfdcChannel');
