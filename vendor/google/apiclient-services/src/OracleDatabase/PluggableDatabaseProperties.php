<?php


namespace Google\Service\OracleDatabase;

class PluggableDatabaseProperties extends \Google\Collection
{
  
  public const LIFECYCLE_STATE_PLUGGABLE_DATABASE_LIFECYCLE_STATE_UNSPECIFIED = 'PLUGGABLE_DATABASE_LIFECYCLE_STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_PROVISIONING = 'PROVISIONING';
  
  public const LIFECYCLE_STATE_AVAILABLE = 'AVAILABLE';
  
  public const LIFECYCLE_STATE_TERMINATING = 'TERMINATING';
  
  public const LIFECYCLE_STATE_TERMINATED = 'TERMINATED';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  
  public const LIFECYCLE_STATE_RELOCATING = 'RELOCATING';
  
  public const LIFECYCLE_STATE_RELOCATED = 'RELOCATED';
  
  public const LIFECYCLE_STATE_REFRESHING = 'REFRESHING';
  
  public const LIFECYCLE_STATE_RESTORE_IN_PROGRESS = 'RESTORE_IN_PROGRESS';
  
  public const LIFECYCLE_STATE_RESTORE_FAILED = 'RESTORE_FAILED';
  
  public const LIFECYCLE_STATE_BACKUP_IN_PROGRESS = 'BACKUP_IN_PROGRESS';
  
  public const LIFECYCLE_STATE_DISABLED = 'DISABLED';
  
  public const OPERATIONS_INSIGHTS_STATE_OPERATIONS_INSIGHTS_STATE_UNSPECIFIED = 'OPERATIONS_INSIGHTS_STATE_UNSPECIFIED';
  
  public const OPERATIONS_INSIGHTS_STATE_ENABLING = 'ENABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_ENABLED = 'ENABLED';
  
  public const OPERATIONS_INSIGHTS_STATE_DISABLING = 'DISABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_NOT_ENABLED = 'NOT_ENABLED';
  
  public const OPERATIONS_INSIGHTS_STATE_FAILED_ENABLING = 'FAILED_ENABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_FAILED_DISABLING = 'FAILED_DISABLING';
  protected $collection_key = 'pdbNodeLevelDetails';
  
  public $compartmentId;
  protected $connectionStringsType = PluggableDatabaseConnectionStrings::class;
  protected $connectionStringsDataType = '';
  
  public $containerDatabaseOcid;
  protected $databaseManagementConfigType = DatabaseManagementConfig::class;
  protected $databaseManagementConfigDataType = '';
  protected $definedTagsType = DefinedTagValue::class;
  protected $definedTagsDataType = 'map';
  
  public $freeformTags;
  
  public $isRestricted;
  
  public $lifecycleDetails;
  
  public $lifecycleState;
  
  public $ocid;
  
  public $operationsInsightsState;
  
  public $pdbName;
  protected $pdbNodeLevelDetailsType = PluggableDatabaseNodeLevelDetails::class;
  protected $pdbNodeLevelDetailsDataType = 'array';

  
  public function setCompartmentId($compartmentId)
  {
    $this->compartmentId = $compartmentId;
  }
  
  public function getCompartmentId()
  {
    return $this->compartmentId;
  }
  
  public function setConnectionStrings(PluggableDatabaseConnectionStrings $connectionStrings)
  {
    $this->connectionStrings = $connectionStrings;
  }
  
  public function getConnectionStrings()
  {
    return $this->connectionStrings;
  }
  
  public function setContainerDatabaseOcid($containerDatabaseOcid)
  {
    $this->containerDatabaseOcid = $containerDatabaseOcid;
  }
  
  public function getContainerDatabaseOcid()
  {
    return $this->containerDatabaseOcid;
  }
  
  public function setDatabaseManagementConfig(DatabaseManagementConfig $databaseManagementConfig)
  {
    $this->databaseManagementConfig = $databaseManagementConfig;
  }
  
  public function getDatabaseManagementConfig()
  {
    return $this->databaseManagementConfig;
  }
  
  public function setDefinedTags($definedTags)
  {
    $this->definedTags = $definedTags;
  }
  
  public function getDefinedTags()
  {
    return $this->definedTags;
  }
  
  public function setFreeformTags($freeformTags)
  {
    $this->freeformTags = $freeformTags;
  }
  
  public function getFreeformTags()
  {
    return $this->freeformTags;
  }
  
  public function setIsRestricted($isRestricted)
  {
    $this->isRestricted = $isRestricted;
  }
  
  public function getIsRestricted()
  {
    return $this->isRestricted;
  }
  
  public function setLifecycleDetails($lifecycleDetails)
  {
    $this->lifecycleDetails = $lifecycleDetails;
  }
  
  public function getLifecycleDetails()
  {
    return $this->lifecycleDetails;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setOperationsInsightsState($operationsInsightsState)
  {
    $this->operationsInsightsState = $operationsInsightsState;
  }
  
  public function getOperationsInsightsState()
  {
    return $this->operationsInsightsState;
  }
  
  public function setPdbName($pdbName)
  {
    $this->pdbName = $pdbName;
  }
  
  public function getPdbName()
  {
    return $this->pdbName;
  }
  
  public function setPdbNodeLevelDetails($pdbNodeLevelDetails)
  {
    $this->pdbNodeLevelDetails = $pdbNodeLevelDetails;
  }
  
  public function getPdbNodeLevelDetails()
  {
    return $this->pdbNodeLevelDetails;
  }
}


class_alias(PluggableDatabaseProperties::class, 'Google_Service_OracleDatabase_PluggableDatabaseProperties');
