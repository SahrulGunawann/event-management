<?php


namespace Google\Service\BigtableAdmin;

class Table extends \Google\Model
{
  
  public const GRANULARITY_TIMESTAMP_GRANULARITY_UNSPECIFIED = 'TIMESTAMP_GRANULARITY_UNSPECIFIED';
  
  public const GRANULARITY_MILLIS = 'MILLIS';
  protected $automatedBackupPolicyType = AutomatedBackupPolicy::class;
  protected $automatedBackupPolicyDataType = '';
  protected $changeStreamConfigType = ChangeStreamConfig::class;
  protected $changeStreamConfigDataType = '';
  protected $clusterStatesType = ClusterState::class;
  protected $clusterStatesDataType = 'map';
  protected $columnFamiliesType = ColumnFamily::class;
  protected $columnFamiliesDataType = 'map';
  
  public $deletionProtection;
  
  public $granularity;
  
  public $name;
  protected $restoreInfoType = RestoreInfo::class;
  protected $restoreInfoDataType = '';
  protected $rowKeySchemaType = GoogleBigtableAdminV2TypeStruct::class;
  protected $rowKeySchemaDataType = '';
  protected $statsType = TableStats::class;
  protected $statsDataType = '';
  protected $tieredStorageConfigType = TieredStorageConfig::class;
  protected $tieredStorageConfigDataType = '';

  
  public function setAutomatedBackupPolicy(AutomatedBackupPolicy $automatedBackupPolicy)
  {
    $this->automatedBackupPolicy = $automatedBackupPolicy;
  }
  
  public function getAutomatedBackupPolicy()
  {
    return $this->automatedBackupPolicy;
  }
  
  public function setChangeStreamConfig(ChangeStreamConfig $changeStreamConfig)
  {
    $this->changeStreamConfig = $changeStreamConfig;
  }
  
  public function getChangeStreamConfig()
  {
    return $this->changeStreamConfig;
  }
  
  public function setClusterStates($clusterStates)
  {
    $this->clusterStates = $clusterStates;
  }
  
  public function getClusterStates()
  {
    return $this->clusterStates;
  }
  
  public function setColumnFamilies($columnFamilies)
  {
    $this->columnFamilies = $columnFamilies;
  }
  
  public function getColumnFamilies()
  {
    return $this->columnFamilies;
  }
  
  public function setDeletionProtection($deletionProtection)
  {
    $this->deletionProtection = $deletionProtection;
  }
  
  public function getDeletionProtection()
  {
    return $this->deletionProtection;
  }
  
  public function setGranularity($granularity)
  {
    $this->granularity = $granularity;
  }
  
  public function getGranularity()
  {
    return $this->granularity;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestoreInfo(RestoreInfo $restoreInfo)
  {
    $this->restoreInfo = $restoreInfo;
  }
  
  public function getRestoreInfo()
  {
    return $this->restoreInfo;
  }
  
  public function setRowKeySchema(GoogleBigtableAdminV2TypeStruct $rowKeySchema)
  {
    $this->rowKeySchema = $rowKeySchema;
  }
  
  public function getRowKeySchema()
  {
    return $this->rowKeySchema;
  }
  
  public function setStats(TableStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setTieredStorageConfig(TieredStorageConfig $tieredStorageConfig)
  {
    $this->tieredStorageConfig = $tieredStorageConfig;
  }
  
  public function getTieredStorageConfig()
  {
    return $this->tieredStorageConfig;
  }
}


class_alias(Table::class, 'Google_Service_BigtableAdmin_Table');
