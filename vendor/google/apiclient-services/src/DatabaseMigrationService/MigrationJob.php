<?php


namespace Google\Service\DatabaseMigrationService;

class MigrationJob extends \Google\Model
{
  
  public const DUMP_TYPE_DUMP_TYPE_UNSPECIFIED = 'DUMP_TYPE_UNSPECIFIED';
  
  public const DUMP_TYPE_LOGICAL = 'LOGICAL';
  
  public const DUMP_TYPE_PHYSICAL = 'PHYSICAL';
  
  public const PHASE_PHASE_UNSPECIFIED = 'PHASE_UNSPECIFIED';
  
  public const PHASE_FULL_DUMP = 'FULL_DUMP';
  
  public const PHASE_CDC = 'CDC';
  
  public const PHASE_PROMOTE_IN_PROGRESS = 'PROMOTE_IN_PROGRESS';
  
  public const PHASE_WAITING_FOR_SOURCE_WRITES_TO_STOP = 'WAITING_FOR_SOURCE_WRITES_TO_STOP';
  
  public const PHASE_PREPARING_THE_DUMP = 'PREPARING_THE_DUMP';
  
  public const PHASE_READY_FOR_PROMOTE = 'READY_FOR_PROMOTE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_RESUMING = 'RESUMING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ONE_TIME = 'ONE_TIME';
  
  public const TYPE_CONTINUOUS = 'CONTINUOUS';
  
  public $cmekKeyName;
  protected $conversionWorkspaceType = ConversionWorkspaceInfo::class;
  protected $conversionWorkspaceDataType = '';
  
  public $createTime;
  
  public $destination;
  protected $destinationDatabaseType = DatabaseType::class;
  protected $destinationDatabaseDataType = '';
  
  public $displayName;
  protected $dumpFlagsType = DumpFlags::class;
  protected $dumpFlagsDataType = '';
  
  public $dumpPath;
  
  public $dumpType;
  
  public $duration;
  
  public $endTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $filter;
  
  public $labels;
  
  public $name;
  protected $objectsConfigType = MigrationJobObjectsConfig::class;
  protected $objectsConfigDataType = '';
  protected $oracleToPostgresConfigType = OracleToPostgresConfig::class;
  protected $oracleToPostgresConfigDataType = '';
  protected $performanceConfigType = PerformanceConfig::class;
  protected $performanceConfigDataType = '';
  
  public $phase;
  protected $reverseSshConnectivityType = ReverseSshConnectivity::class;
  protected $reverseSshConnectivityDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $source;
  protected $sourceDatabaseType = DatabaseType::class;
  protected $sourceDatabaseDataType = '';
  protected $sqlserverHomogeneousMigrationJobConfigType = SqlServerHomogeneousMigrationJobConfig::class;
  protected $sqlserverHomogeneousMigrationJobConfigDataType = '';
  protected $sqlserverToPostgresConfigType = SqlServerToPostgresConfig::class;
  protected $sqlserverToPostgresConfigDataType = '';
  
  public $state;
  protected $staticIpConnectivityType = StaticIpConnectivity::class;
  protected $staticIpConnectivityDataType = '';
  
  public $type;
  
  public $updateTime;
  protected $vpcPeeringConnectivityType = VpcPeeringConnectivity::class;
  protected $vpcPeeringConnectivityDataType = '';

  
  public function setCmekKeyName($cmekKeyName)
  {
    $this->cmekKeyName = $cmekKeyName;
  }
  
  public function getCmekKeyName()
  {
    return $this->cmekKeyName;
  }
  
  public function setConversionWorkspace(ConversionWorkspaceInfo $conversionWorkspace)
  {
    $this->conversionWorkspace = $conversionWorkspace;
  }
  
  public function getConversionWorkspace()
  {
    return $this->conversionWorkspace;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDestinationDatabase(DatabaseType $destinationDatabase)
  {
    $this->destinationDatabase = $destinationDatabase;
  }
  
  public function getDestinationDatabase()
  {
    return $this->destinationDatabase;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDumpFlags(DumpFlags $dumpFlags)
  {
    $this->dumpFlags = $dumpFlags;
  }
  
  public function getDumpFlags()
  {
    return $this->dumpFlags;
  }
  
  public function setDumpPath($dumpPath)
  {
    $this->dumpPath = $dumpPath;
  }
  
  public function getDumpPath()
  {
    return $this->dumpPath;
  }
  
  public function setDumpType($dumpType)
  {
    $this->dumpType = $dumpType;
  }
  
  public function getDumpType()
  {
    return $this->dumpType;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectsConfig(MigrationJobObjectsConfig $objectsConfig)
  {
    $this->objectsConfig = $objectsConfig;
  }
  
  public function getObjectsConfig()
  {
    return $this->objectsConfig;
  }
  
  public function setOracleToPostgresConfig(OracleToPostgresConfig $oracleToPostgresConfig)
  {
    $this->oracleToPostgresConfig = $oracleToPostgresConfig;
  }
  
  public function getOracleToPostgresConfig()
  {
    return $this->oracleToPostgresConfig;
  }
  
  public function setPerformanceConfig(PerformanceConfig $performanceConfig)
  {
    $this->performanceConfig = $performanceConfig;
  }
  
  public function getPerformanceConfig()
  {
    return $this->performanceConfig;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setReverseSshConnectivity(ReverseSshConnectivity $reverseSshConnectivity)
  {
    $this->reverseSshConnectivity = $reverseSshConnectivity;
  }
  
  public function getReverseSshConnectivity()
  {
    return $this->reverseSshConnectivity;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourceDatabase(DatabaseType $sourceDatabase)
  {
    $this->sourceDatabase = $sourceDatabase;
  }
  
  public function getSourceDatabase()
  {
    return $this->sourceDatabase;
  }
  
  public function setSqlserverHomogeneousMigrationJobConfig(SqlServerHomogeneousMigrationJobConfig $sqlserverHomogeneousMigrationJobConfig)
  {
    $this->sqlserverHomogeneousMigrationJobConfig = $sqlserverHomogeneousMigrationJobConfig;
  }
  
  public function getSqlserverHomogeneousMigrationJobConfig()
  {
    return $this->sqlserverHomogeneousMigrationJobConfig;
  }
  
  public function setSqlserverToPostgresConfig(SqlServerToPostgresConfig $sqlserverToPostgresConfig)
  {
    $this->sqlserverToPostgresConfig = $sqlserverToPostgresConfig;
  }
  
  public function getSqlserverToPostgresConfig()
  {
    return $this->sqlserverToPostgresConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStaticIpConnectivity(StaticIpConnectivity $staticIpConnectivity)
  {
    $this->staticIpConnectivity = $staticIpConnectivity;
  }
  
  public function getStaticIpConnectivity()
  {
    return $this->staticIpConnectivity;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVpcPeeringConnectivity(VpcPeeringConnectivity $vpcPeeringConnectivity)
  {
    $this->vpcPeeringConnectivity = $vpcPeeringConnectivity;
  }
  
  public function getVpcPeeringConnectivity()
  {
    return $this->vpcPeeringConnectivity;
  }
}


class_alias(MigrationJob::class, 'Google_Service_DatabaseMigrationService_MigrationJob');
