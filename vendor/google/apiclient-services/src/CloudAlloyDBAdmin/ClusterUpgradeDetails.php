<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ClusterUpgradeDetails extends \Google\Collection
{
  
  public const CLUSTER_TYPE_CLUSTER_TYPE_UNSPECIFIED = 'CLUSTER_TYPE_UNSPECIFIED';
  
  public const CLUSTER_TYPE_PRIMARY = 'PRIMARY';
  
  public const CLUSTER_TYPE_SECONDARY = 'SECONDARY';
  
  public const DATABASE_VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const UPGRADE_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const UPGRADE_STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const UPGRADE_STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const UPGRADE_STATUS_SUCCESS = 'SUCCESS';
  
  public const UPGRADE_STATUS_FAILED = 'FAILED';
  
  public const UPGRADE_STATUS_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const UPGRADE_STATUS_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const UPGRADE_STATUS_CANCELLED = 'CANCELLED';
  protected $collection_key = 'stageInfo';
  
  public $clusterType;
  
  public $databaseVersion;
  protected $instanceUpgradeDetailsType = InstanceUpgradeDetails::class;
  protected $instanceUpgradeDetailsDataType = 'array';
  
  public $name;
  protected $stageInfoType = StageInfo::class;
  protected $stageInfoDataType = 'array';
  
  public $upgradeStatus;

  
  public function setClusterType($clusterType)
  {
    $this->clusterType = $clusterType;
  }
  
  public function getClusterType()
  {
    return $this->clusterType;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setInstanceUpgradeDetails($instanceUpgradeDetails)
  {
    $this->instanceUpgradeDetails = $instanceUpgradeDetails;
  }
  
  public function getInstanceUpgradeDetails()
  {
    return $this->instanceUpgradeDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStageInfo($stageInfo)
  {
    $this->stageInfo = $stageInfo;
  }
  
  public function getStageInfo()
  {
    return $this->stageInfo;
  }
  
  public function setUpgradeStatus($upgradeStatus)
  {
    $this->upgradeStatus = $upgradeStatus;
  }
  
  public function getUpgradeStatus()
  {
    return $this->upgradeStatus;
  }
}


class_alias(ClusterUpgradeDetails::class, 'Google_Service_CloudAlloyDBAdmin_ClusterUpgradeDetails');
