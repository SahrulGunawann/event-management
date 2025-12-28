<?php


namespace Google\Service\AccessContextManager;

class MethodSelector extends \Google\Model
{
  
  public $method;
  
  public $permission;

  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(MethodSelector::class, 'Google_Service_AccessContextManager_MethodSelector');
