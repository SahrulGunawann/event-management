<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1IdentityMappingEntry extends \Google\Model
{
  
  public $externalIdentity;
  
  public $externalIdentityName;
  
  public $groupId;
  
  public $userId;

  
  public function setExternalIdentity($externalIdentity)
  {
    $this->externalIdentity = $externalIdentity;
  }
  
  public function getExternalIdentity()
  {
    return $this->externalIdentity;
  }
  
  public function setExternalIdentityName($externalIdentityName)
  {
    $this->externalIdentityName = $externalIdentityName;
  }
  
  public function getExternalIdentityName()
  {
    return $this->externalIdentityName;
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


class_alias(GoogleCloudDiscoveryengineV1IdentityMappingEntry::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1IdentityMappingEntry');
