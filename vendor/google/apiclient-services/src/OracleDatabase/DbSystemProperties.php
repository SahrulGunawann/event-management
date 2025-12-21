<?php


namespace Google\Service\OracleDatabase;

class DbSystemProperties extends \Google\Collection
{
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_UNSPECIFIED = 'COMPUTE_MODEL_UNSPECIFIED';
  
  public const COMPUTE_MODEL_ECPU = 'ECPU';
  
  public const COMPUTE_MODEL_OCPU = 'OCPU';
  
  public const DATABASE_EDITION_DB_SYSTEM_DATABASE_EDITION_UNSPECIFIED = 'DB_SYSTEM_DATABASE_EDITION_UNSPECIFIED';
  
  public const DATABASE_EDITION_STANDARD_EDITION = 'STANDARD_EDITION';
  
  public const DATABASE_EDITION_ENTERPRISE_EDITION = 'ENTERPRISE_EDITION';
  
  public const DATABASE_EDITION_ENTERPRISE_EDITION_HIGH_PERFORMANCE = 'ENTERPRISE_EDITION_HIGH_PERFORMANCE';
  
  public const LICENSE_MODEL_LICENSE_MODEL_UNSPECIFIED = 'LICENSE_MODEL_UNSPECIFIED';
  
  public const LICENSE_MODEL_LICENSE_INCLUDED = 'LICENSE_INCLUDED';
  
  public const LICENSE_MODEL_BRING_YOUR_OWN_LICENSE = 'BRING_YOUR_OWN_LICENSE';
  
  public const LIFECYCLE_STATE_DB_SYSTEM_LIFECYCLE_STATE_UNSPECIFIED = 'DB_SYSTEM_LIFECYCLE_STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_PROVISIONING = 'PROVISIONING';
  
  public const LIFECYCLE_STATE_AVAILABLE = 'AVAILABLE';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const LIFECYCLE_STATE_TERMINATING = 'TERMINATING';
  
  public const LIFECYCLE_STATE_TERMINATED = 'TERMINATED';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  
  public const LIFECYCLE_STATE_MIGRATED = 'MIGRATED';
  
  public const LIFECYCLE_STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  
  public const LIFECYCLE_STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const LIFECYCLE_STATE_UPGRADING = 'UPGRADING';
  protected $collection_key = 'sshPublicKeys';
  
  public $computeCount;
  
  public $computeModel;
  protected $dataCollectionOptionsType = DataCollectionOptionsDbSystem::class;
  protected $dataCollectionOptionsDataType = '';
  
  public $dataStorageSizeGb;
  
  public $databaseEdition;
  protected $dbHomeType = DbHome::class;
  protected $dbHomeDataType = '';
  protected $dbSystemOptionsType = DbSystemOptions::class;
  protected $dbSystemOptionsDataType = '';
  
  public $domain;
  
  public $hostname;
  
  public $hostnamePrefix;
  
  public $initialDataStorageSizeGb;
  
  public $licenseModel;
  
  public $lifecycleState;
  
  public $memorySizeGb;
  
  public $nodeCount;
  
  public $ocid;
  
  public $privateIp;
  
  public $recoStorageSizeGb;
  
  public $shape;
  
  public $sshPublicKeys;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

  
  public function setComputeCount($computeCount)
  {
    $this->computeCount = $computeCount;
  }
  
  public function getComputeCount()
  {
    return $this->computeCount;
  }
  
  public function setComputeModel($computeModel)
  {
    $this->computeModel = $computeModel;
  }
  
  public function getComputeModel()
  {
    return $this->computeModel;
  }
  
  public function setDataCollectionOptions(DataCollectionOptionsDbSystem $dataCollectionOptions)
  {
    $this->dataCollectionOptions = $dataCollectionOptions;
  }
  
  public function getDataCollectionOptions()
  {
    return $this->dataCollectionOptions;
  }
  
  public function setDataStorageSizeGb($dataStorageSizeGb)
  {
    $this->dataStorageSizeGb = $dataStorageSizeGb;
  }
  
  public function getDataStorageSizeGb()
  {
    return $this->dataStorageSizeGb;
  }
  
  public function setDatabaseEdition($databaseEdition)
  {
    $this->databaseEdition = $databaseEdition;
  }
  
  public function getDatabaseEdition()
  {
    return $this->databaseEdition;
  }
  
  public function setDbHome(DbHome $dbHome)
  {
    $this->dbHome = $dbHome;
  }
  
  public function getDbHome()
  {
    return $this->dbHome;
  }
  
  public function setDbSystemOptions(DbSystemOptions $dbSystemOptions)
  {
    $this->dbSystemOptions = $dbSystemOptions;
  }
  
  public function getDbSystemOptions()
  {
    return $this->dbSystemOptions;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setHostnamePrefix($hostnamePrefix)
  {
    $this->hostnamePrefix = $hostnamePrefix;
  }
  
  public function getHostnamePrefix()
  {
    return $this->hostnamePrefix;
  }
  
  public function setInitialDataStorageSizeGb($initialDataStorageSizeGb)
  {
    $this->initialDataStorageSizeGb = $initialDataStorageSizeGb;
  }
  
  public function getInitialDataStorageSizeGb()
  {
    return $this->initialDataStorageSizeGb;
  }
  
  public function setLicenseModel($licenseModel)
  {
    $this->licenseModel = $licenseModel;
  }
  
  public function getLicenseModel()
  {
    return $this->licenseModel;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setPrivateIp($privateIp)
  {
    $this->privateIp = $privateIp;
  }
  
  public function getPrivateIp()
  {
    return $this->privateIp;
  }
  
  public function setRecoStorageSizeGb($recoStorageSizeGb)
  {
    $this->recoStorageSizeGb = $recoStorageSizeGb;
  }
  
  public function getRecoStorageSizeGb()
  {
    return $this->recoStorageSizeGb;
  }
  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  
  public function setSshPublicKeys($sshPublicKeys)
  {
    $this->sshPublicKeys = $sshPublicKeys;
  }
  
  public function getSshPublicKeys()
  {
    return $this->sshPublicKeys;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(DbSystemProperties::class, 'Google_Service_OracleDatabase_DbSystemProperties');
