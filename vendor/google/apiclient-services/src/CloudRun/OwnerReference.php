<?php


namespace Google\Service\CloudRun;

class OwnerReference extends \Google\Model
{
  
  public $apiVersion;
  
  public $blockOwnerDeletion;
  
  public $controller;
  
  public $kind;
  
  public $name;
  
  public $uid;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setBlockOwnerDeletion($blockOwnerDeletion)
  {
    $this->blockOwnerDeletion = $blockOwnerDeletion;
  }
  
  public function getBlockOwnerDeletion()
  {
    return $this->blockOwnerDeletion;
  }
  
  public function setController($controller)
  {
    $this->controller = $controller;
  }
  
  public function getController()
  {
    return $this->controller;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(OwnerReference::class, 'Google_Service_CloudRun_OwnerReference');
