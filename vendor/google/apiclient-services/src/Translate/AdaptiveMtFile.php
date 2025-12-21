<?php


namespace Google\Service\Translate;

class AdaptiveMtFile extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $entryCount;
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntryCount($entryCount)
  {
    $this->entryCount = $entryCount;
  }
  
  public function getEntryCount()
  {
    return $this->entryCount;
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


class_alias(AdaptiveMtFile::class, 'Google_Service_Translate_AdaptiveMtFile');
