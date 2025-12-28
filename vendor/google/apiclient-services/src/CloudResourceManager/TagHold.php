<?php


namespace Google\Service\CloudResourceManager;

class TagHold extends \Google\Model
{
  
  public $createTime;
  
  public $helpLink;
  
  public $holder;
  
  public $name;
  
  public $origin;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHelpLink($helpLink)
  {
    $this->helpLink = $helpLink;
  }
  
  public function getHelpLink()
  {
    return $this->helpLink;
  }
  
  public function setHolder($holder)
  {
    $this->holder = $holder;
  }
  
  public function getHolder()
  {
    return $this->holder;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(TagHold::class, 'Google_Service_CloudResourceManager_TagHold');
