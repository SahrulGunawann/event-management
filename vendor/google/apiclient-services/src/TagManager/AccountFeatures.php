<?php


namespace Google\Service\TagManager;

class AccountFeatures extends \Google\Model
{
  
  public $supportMultipleContainers;
  
  public $supportUserPermissions;

  
  public function setSupportMultipleContainers($supportMultipleContainers)
  {
    $this->supportMultipleContainers = $supportMultipleContainers;
  }
  
  public function getSupportMultipleContainers()
  {
    return $this->supportMultipleContainers;
  }
  
  public function setSupportUserPermissions($supportUserPermissions)
  {
    $this->supportUserPermissions = $supportUserPermissions;
  }
  
  public function getSupportUserPermissions()
  {
    return $this->supportUserPermissions;
  }
}


class_alias(AccountFeatures::class, 'Google_Service_TagManager_AccountFeatures');
