<?php


namespace Google\Service\DeveloperConnect;

class User extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $lastTokenRequestTime;
  
  public $name;

  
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
  
  public function setLastTokenRequestTime($lastTokenRequestTime)
  {
    $this->lastTokenRequestTime = $lastTokenRequestTime;
  }
  
  public function getLastTokenRequestTime()
  {
    return $this->lastTokenRequestTime;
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


class_alias(User::class, 'Google_Service_DeveloperConnect_User');
