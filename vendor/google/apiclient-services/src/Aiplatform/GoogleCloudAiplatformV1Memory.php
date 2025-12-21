<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Memory extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $createTime;
  
  public $description;
  
  public $disableMemoryRevisions;
  
  public $displayName;
  
  public $expireTime;
  
  public $fact;
  
  public $name;
  
  public $revisionExpireTime;
  
  public $revisionLabels;
  
  public $revisionTtl;
  
  public $scope;
  protected $topicsType = GoogleCloudAiplatformV1MemoryTopicId::class;
  protected $topicsDataType = 'array';
  
  public $ttl;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableMemoryRevisions($disableMemoryRevisions)
  {
    $this->disableMemoryRevisions = $disableMemoryRevisions;
  }
  
  public function getDisableMemoryRevisions()
  {
    return $this->disableMemoryRevisions;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFact($fact)
  {
    $this->fact = $fact;
  }
  
  public function getFact()
  {
    return $this->fact;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionExpireTime($revisionExpireTime)
  {
    $this->revisionExpireTime = $revisionExpireTime;
  }
  
  public function getRevisionExpireTime()
  {
    return $this->revisionExpireTime;
  }
  
  public function setRevisionLabels($revisionLabels)
  {
    $this->revisionLabels = $revisionLabels;
  }
  
  public function getRevisionLabels()
  {
    return $this->revisionLabels;
  }
  
  public function setRevisionTtl($revisionTtl)
  {
    $this->revisionTtl = $revisionTtl;
  }
  
  public function getRevisionTtl()
  {
    return $this->revisionTtl;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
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


class_alias(GoogleCloudAiplatformV1Memory::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Memory');
