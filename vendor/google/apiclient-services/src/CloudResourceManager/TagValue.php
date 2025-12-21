<?php


namespace Google\Service\CloudResourceManager;

class TagValue extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $name;
  
  public $namespacedName;
  
  public $parent;
  
  public $shortName;
  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamespacedName($namespacedName)
  {
    $this->namespacedName = $namespacedName;
  }
  
  public function getNamespacedName()
  {
    return $this->namespacedName;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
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


class_alias(TagValue::class, 'Google_Service_CloudResourceManager_TagValue');
