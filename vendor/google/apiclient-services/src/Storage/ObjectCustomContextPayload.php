<?php


namespace Google\Service\Storage;

class ObjectCustomContextPayload extends \Google\Model
{
  
  public $createTime;
  
  public $updateTime;
  
  public $value;

  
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
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ObjectCustomContextPayload::class, 'Google_Service_Storage_ObjectCustomContextPayload');
