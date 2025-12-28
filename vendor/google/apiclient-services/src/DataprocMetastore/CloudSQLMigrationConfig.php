<?php


namespace Google\Service\DataprocMetastore;

class CloudSQLMigrationConfig extends \Google\Model
{
  protected $cdcConfigType = CdcConfig::class;
  protected $cdcConfigDataType = '';
  protected $cloudSqlConnectionConfigType = CloudSQLConnectionConfig::class;
  protected $cloudSqlConnectionConfigDataType = '';

  
  public function setCdcConfig(CdcConfig $cdcConfig)
  {
    $this->cdcConfig = $cdcConfig;
  }
  
  public function getCdcConfig()
  {
    return $this->cdcConfig;
  }
  
  public function setCloudSqlConnectionConfig(CloudSQLConnectionConfig $cloudSqlConnectionConfig)
  {
    $this->cloudSqlConnectionConfig = $cloudSqlConnectionConfig;
  }
  
  public function getCloudSqlConnectionConfig()
  {
    return $this->cloudSqlConnectionConfig;
  }
}


class_alias(CloudSQLMigrationConfig::class, 'Google_Service_DataprocMetastore_CloudSQLMigrationConfig');
