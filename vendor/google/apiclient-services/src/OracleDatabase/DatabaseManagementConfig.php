<?php


namespace Google\Service\OracleDatabase;

class DatabaseManagementConfig extends \Google\Model
{
  
  public const MANAGEMENT_STATE_MANAGEMENT_STATE_UNSPECIFIED = 'MANAGEMENT_STATE_UNSPECIFIED';
  
  public const MANAGEMENT_STATE_ENABLING = 'ENABLING';
  
  public const MANAGEMENT_STATE_ENABLED = 'ENABLED';
  
  public const MANAGEMENT_STATE_DISABLING = 'DISABLING';
  
  public const MANAGEMENT_STATE_DISABLED = 'DISABLED';
  
  public const MANAGEMENT_STATE_UPDATING = 'UPDATING';
  
  public const MANAGEMENT_STATE_FAILED_ENABLING = 'FAILED_ENABLING';
  
  public const MANAGEMENT_STATE_FAILED_DISABLING = 'FAILED_DISABLING';
  
  public const MANAGEMENT_STATE_FAILED_UPDATING = 'FAILED_UPDATING';
  
  public const MANAGEMENT_TYPE_MANAGEMENT_TYPE_UNSPECIFIED = 'MANAGEMENT_TYPE_UNSPECIFIED';
  
  public const MANAGEMENT_TYPE_BASIC = 'BASIC';
  
  public const MANAGEMENT_TYPE_ADVANCED = 'ADVANCED';
  
  public $managementState;
  
  public $managementType;

  
  public function setManagementState($managementState)
  {
    $this->managementState = $managementState;
  }
  
  public function getManagementState()
  {
    return $this->managementState;
  }
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
  }
}


class_alias(DatabaseManagementConfig::class, 'Google_Service_OracleDatabase_DatabaseManagementConfig');
