<?php


namespace Google\Service\CloudKMS;

class KeyRing extends \Google\Model
{
  
  public $createTime;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(KeyRing::class, 'Google_Service_CloudKMS_KeyRing');
