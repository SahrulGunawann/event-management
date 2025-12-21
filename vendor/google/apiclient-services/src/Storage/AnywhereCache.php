<?php


namespace Google\Service\Storage;

class AnywhereCache extends \Google\Model
{
  
  public $admissionPolicy;
  
  public $anywhereCacheId;
  
  public $bucket;
  
  public $createTime;
  
  public $id;
  
  public $kind;
  
  public $pendingUpdate;
  
  public $selfLink;
  
  public $state;
  
  public $ttl;
  
  public $updateTime;
  
  public $zone;

  
  public function setAdmissionPolicy($admissionPolicy)
  {
    $this->admissionPolicy = $admissionPolicy;
  }
  
  public function getAdmissionPolicy()
  {
    return $this->admissionPolicy;
  }
  
  public function setAnywhereCacheId($anywhereCacheId)
  {
    $this->anywhereCacheId = $anywhereCacheId;
  }
  
  public function getAnywhereCacheId()
  {
    return $this->anywhereCacheId;
  }
  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPendingUpdate($pendingUpdate)
  {
    $this->pendingUpdate = $pendingUpdate;
  }
  
  public function getPendingUpdate()
  {
    return $this->pendingUpdate;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(AnywhereCache::class, 'Google_Service_Storage_AnywhereCache');
