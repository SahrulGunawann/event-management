<?php


namespace Google\Service\DatabaseMigrationService;

class CloudSqlSettings extends \Google\Model
{
  
  public const ACTIVATION_POLICY_SQL_ACTIVATION_POLICY_UNSPECIFIED = 'SQL_ACTIVATION_POLICY_UNSPECIFIED';
  
  public const ACTIVATION_POLICY_ALWAYS = 'ALWAYS';
  
  public const ACTIVATION_POLICY_NEVER = 'NEVER';
  
  public const AVAILABILITY_TYPE_SQL_AVAILABILITY_TYPE_UNSPECIFIED = 'SQL_AVAILABILITY_TYPE_UNSPECIFIED';
  
  public const AVAILABILITY_TYPE_ZONAL = 'ZONAL';
  
  public const AVAILABILITY_TYPE_REGIONAL = 'REGIONAL';
  
  public const DATA_DISK_TYPE_SQL_DATA_DISK_TYPE_UNSPECIFIED = 'SQL_DATA_DISK_TYPE_UNSPECIFIED';
  
  public const DATA_DISK_TYPE_PD_SSD = 'PD_SSD';
  
  public const DATA_DISK_TYPE_PD_HDD = 'PD_HDD';
  
  public const DATA_DISK_TYPE_HYPERDISK_BALANCED = 'HYPERDISK_BALANCED';
  
  public const DATABASE_VERSION_SQL_DATABASE_VERSION_UNSPECIFIED = 'SQL_DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_MYSQL_5_6 = 'MYSQL_5_6';
  
  public const DATABASE_VERSION_MYSQL_5_7 = 'MYSQL_5_7';
  
  public const DATABASE_VERSION_MYSQL_8_0 = 'MYSQL_8_0';
  
  public const DATABASE_VERSION_MYSQL_8_0_18 = 'MYSQL_8_0_18';
  
  public const DATABASE_VERSION_MYSQL_8_0_26 = 'MYSQL_8_0_26';
  
  public const DATABASE_VERSION_MYSQL_8_0_27 = 'MYSQL_8_0_27';
  
  public const DATABASE_VERSION_MYSQL_8_0_28 = 'MYSQL_8_0_28';
  
  public const DATABASE_VERSION_MYSQL_8_0_30 = 'MYSQL_8_0_30';
  
  public const DATABASE_VERSION_MYSQL_8_0_31 = 'MYSQL_8_0_31';
  
  public const DATABASE_VERSION_MYSQL_8_0_32 = 'MYSQL_8_0_32';
  
  public const DATABASE_VERSION_MYSQL_8_0_33 = 'MYSQL_8_0_33';
  
  public const DATABASE_VERSION_MYSQL_8_0_34 = 'MYSQL_8_0_34';
  
  public const DATABASE_VERSION_MYSQL_8_0_35 = 'MYSQL_8_0_35';
  
  public const DATABASE_VERSION_MYSQL_8_0_36 = 'MYSQL_8_0_36';
  
  public const DATABASE_VERSION_MYSQL_8_0_37 = 'MYSQL_8_0_37';
  
  public const DATABASE_VERSION_MYSQL_8_4 = 'MYSQL_8_4';
  
  public const DATABASE_VERSION_POSTGRES_9_6 = 'POSTGRES_9_6';
  
  public const DATABASE_VERSION_POSTGRES_11 = 'POSTGRES_11';
  
  public const DATABASE_VERSION_POSTGRES_10 = 'POSTGRES_10';
  
  public const DATABASE_VERSION_POSTGRES_12 = 'POSTGRES_12';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public $activationPolicy;
  
  public $autoStorageIncrease;
  
  public $availabilityType;
  
  public $cmekKeyName;
  
  public $collation;
  protected $dataCacheConfigType = DataCacheConfig::class;
  protected $dataCacheConfigDataType = '';
  
  public $dataDiskProvisionedIops;
  
  public $dataDiskProvisionedThroughput;
  
  public $dataDiskSizeGb;
  
  public $dataDiskType;
  
  public $databaseFlags;
  
  public $databaseVersion;
  
  public $databaseVersionName;
  
  public $edition;
  protected $ipConfigType = SqlIpConfig::class;
  protected $ipConfigDataType = '';
  
  public $rootPassword;
  
  public $rootPasswordSet;
  
  public $secondaryZone;
  
  public $sourceId;
  
  public $storageAutoResizeLimit;
  
  public $tier;
  
  public $userLabels;
  
  public $zone;

  
  public function setActivationPolicy($activationPolicy)
  {
    $this->activationPolicy = $activationPolicy;
  }
  
  public function getActivationPolicy()
  {
    return $this->activationPolicy;
  }
  
  public function setAutoStorageIncrease($autoStorageIncrease)
  {
    $this->autoStorageIncrease = $autoStorageIncrease;
  }
  
  public function getAutoStorageIncrease()
  {
    return $this->autoStorageIncrease;
  }
  
  public function setAvailabilityType($availabilityType)
  {
    $this->availabilityType = $availabilityType;
  }
  
  public function getAvailabilityType()
  {
    return $this->availabilityType;
  }
  
  public function setCmekKeyName($cmekKeyName)
  {
    $this->cmekKeyName = $cmekKeyName;
  }
  
  public function getCmekKeyName()
  {
    return $this->cmekKeyName;
  }
  
  public function setCollation($collation)
  {
    $this->collation = $collation;
  }
  
  public function getCollation()
  {
    return $this->collation;
  }
  
  public function setDataCacheConfig(DataCacheConfig $dataCacheConfig)
  {
    $this->dataCacheConfig = $dataCacheConfig;
  }
  
  public function getDataCacheConfig()
  {
    return $this->dataCacheConfig;
  }
  
  public function setDataDiskProvisionedIops($dataDiskProvisionedIops)
  {
    $this->dataDiskProvisionedIops = $dataDiskProvisionedIops;
  }
  
  public function getDataDiskProvisionedIops()
  {
    return $this->dataDiskProvisionedIops;
  }
  
  public function setDataDiskProvisionedThroughput($dataDiskProvisionedThroughput)
  {
    $this->dataDiskProvisionedThroughput = $dataDiskProvisionedThroughput;
  }
  
  public function getDataDiskProvisionedThroughput()
  {
    return $this->dataDiskProvisionedThroughput;
  }
  
  public function setDataDiskSizeGb($dataDiskSizeGb)
  {
    $this->dataDiskSizeGb = $dataDiskSizeGb;
  }
  
  public function getDataDiskSizeGb()
  {
    return $this->dataDiskSizeGb;
  }
  
  public function setDataDiskType($dataDiskType)
  {
    $this->dataDiskType = $dataDiskType;
  }
  
  public function getDataDiskType()
  {
    return $this->dataDiskType;
  }
  
  public function setDatabaseFlags($databaseFlags)
  {
    $this->databaseFlags = $databaseFlags;
  }
  
  public function getDatabaseFlags()
  {
    return $this->databaseFlags;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDatabaseVersionName($databaseVersionName)
  {
    $this->databaseVersionName = $databaseVersionName;
  }
  
  public function getDatabaseVersionName()
  {
    return $this->databaseVersionName;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setIpConfig(SqlIpConfig $ipConfig)
  {
    $this->ipConfig = $ipConfig;
  }
  
  public function getIpConfig()
  {
    return $this->ipConfig;
  }
  
  public function setRootPassword($rootPassword)
  {
    $this->rootPassword = $rootPassword;
  }
  
  public function getRootPassword()
  {
    return $this->rootPassword;
  }
  
  public function setRootPasswordSet($rootPasswordSet)
  {
    $this->rootPasswordSet = $rootPasswordSet;
  }
  
  public function getRootPasswordSet()
  {
    return $this->rootPasswordSet;
  }
  
  public function setSecondaryZone($secondaryZone)
  {
    $this->secondaryZone = $secondaryZone;
  }
  
  public function getSecondaryZone()
  {
    return $this->secondaryZone;
  }
  
  public function setSourceId($sourceId)
  {
    $this->sourceId = $sourceId;
  }
  
  public function getSourceId()
  {
    return $this->sourceId;
  }
  
  public function setStorageAutoResizeLimit($storageAutoResizeLimit)
  {
    $this->storageAutoResizeLimit = $storageAutoResizeLimit;
  }
  
  public function getStorageAutoResizeLimit()
  {
    return $this->storageAutoResizeLimit;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(CloudSqlSettings::class, 'Google_Service_DatabaseMigrationService_CloudSqlSettings');
