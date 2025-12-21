<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseInstance extends \Google\Model
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_PRIMARY = 'PRIMARY';
  
  public const ROLE_SECONDARY = 'SECONDARY';
  
  public const ROLE_ARBITER = 'ARBITER';
  
  public $instanceName;
  protected $networkType = DatabaseInstanceNetwork::class;
  protected $networkDataType = '';
  
  public $role;

  
  public function setInstanceName($instanceName)
  {
    $this->instanceName = $instanceName;
  }
  
  public function getInstanceName()
  {
    return $this->instanceName;
  }
  
  public function setNetwork(DatabaseInstanceNetwork $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(DatabaseInstance::class, 'Google_Service_MigrationCenterAPI_DatabaseInstance');
