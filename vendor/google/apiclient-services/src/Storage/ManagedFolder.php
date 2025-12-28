<?php


namespace Google\Service\Storage;

class ManagedFolder extends \Google\Model
{
  
  public $bucket;
  
  public $createTime;
  
  public $id;
  
  public $kind;
  
  public $metageneration;
  
  public $name;
  
  public $selfLink;
  
  public $updateTime;

  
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
  
  public function setMetageneration($metageneration)
  {
    $this->metageneration = $metageneration;
  }
  
  public function getMetageneration()
  {
    return $this->metageneration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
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


class_alias(ManagedFolder::class, 'Google_Service_Storage_ManagedFolder');
