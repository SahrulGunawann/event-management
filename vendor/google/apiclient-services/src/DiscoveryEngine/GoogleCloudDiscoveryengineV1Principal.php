<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Principal extends \Google\Model
{
  
  public $externalEntityId;
  
  public $groupId;
  
  public $userId;

  
  public function setExternalEntityId($externalEntityId)
  {
    $this->externalEntityId = $externalEntityId;
  }
  
  public function getExternalEntityId()
  {
    return $this->externalEntityId;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Principal::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Principal');
