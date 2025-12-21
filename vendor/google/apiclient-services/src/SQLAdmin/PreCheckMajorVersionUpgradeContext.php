<?php


namespace Google\Service\SQLAdmin;

class PreCheckMajorVersionUpgradeContext extends \Google\Collection
{
  
  public const TARGET_DATABASE_VERSION_SQL_DATABASE_VERSION_UNSPECIFIED = 'SQL_DATABASE_VERSION_UNSPECIFIED';
  
  public const TARGET_DATABASE_VERSION_MYSQL_5_1 = 'MYSQL_5_1';
  
  public const TARGET_DATABASE_VERSION_MYSQL_5_5 = 'MYSQL_5_5';
  
  public const TARGET_DATABASE_VERSION_MYSQL_5_6 = 'MYSQL_5_6';
  
  public const TARGET_DATABASE_VERSION_MYSQL_5_7 = 'MYSQL_5_7';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0 = 'MYSQL_8_0';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_18 = 'MYSQL_8_0_18';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_26 = 'MYSQL_8_0_26';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_27 = 'MYSQL_8_0_27';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_28 = 'MYSQL_8_0_28';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_29 = 'MYSQL_8_0_29';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_30 = 'MYSQL_8_0_30';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_31 = 'MYSQL_8_0_31';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_32 = 'MYSQL_8_0_32';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_33 = 'MYSQL_8_0_33';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_34 = 'MYSQL_8_0_34';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_35 = 'MYSQL_8_0_35';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_36 = 'MYSQL_8_0_36';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_37 = 'MYSQL_8_0_37';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_39 = 'MYSQL_8_0_39';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_40 = 'MYSQL_8_0_40';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_41 = 'MYSQL_8_0_41';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_42 = 'MYSQL_8_0_42';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_43 = 'MYSQL_8_0_43';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_44 = 'MYSQL_8_0_44';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_45 = 'MYSQL_8_0_45';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_0_46 = 'MYSQL_8_0_46';
  
  public const TARGET_DATABASE_VERSION_MYSQL_8_4 = 'MYSQL_8_4';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2017_STANDARD = 'SQLSERVER_2017_STANDARD';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2017_ENTERPRISE = 'SQLSERVER_2017_ENTERPRISE';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2017_EXPRESS = 'SQLSERVER_2017_EXPRESS';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2017_WEB = 'SQLSERVER_2017_WEB';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_9_6 = 'POSTGRES_9_6';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_10 = 'POSTGRES_10';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_11 = 'POSTGRES_11';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_12 = 'POSTGRES_12';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const TARGET_DATABASE_VERSION_POSTGRES_18 = 'POSTGRES_18';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2019_STANDARD = 'SQLSERVER_2019_STANDARD';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2019_ENTERPRISE = 'SQLSERVER_2019_ENTERPRISE';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2019_EXPRESS = 'SQLSERVER_2019_EXPRESS';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2019_WEB = 'SQLSERVER_2019_WEB';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2022_STANDARD = 'SQLSERVER_2022_STANDARD';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2022_ENTERPRISE = 'SQLSERVER_2022_ENTERPRISE';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2022_EXPRESS = 'SQLSERVER_2022_EXPRESS';
  
  public const TARGET_DATABASE_VERSION_SQLSERVER_2022_WEB = 'SQLSERVER_2022_WEB';
  protected $collection_key = 'preCheckResponse';
  
  public $kind;
  protected $preCheckResponseType = PreCheckResponse::class;
  protected $preCheckResponseDataType = 'array';
  
  public $targetDatabaseVersion;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPreCheckResponse($preCheckResponse)
  {
    $this->preCheckResponse = $preCheckResponse;
  }
  
  public function getPreCheckResponse()
  {
    return $this->preCheckResponse;
  }
  
  public function setTargetDatabaseVersion($targetDatabaseVersion)
  {
    $this->targetDatabaseVersion = $targetDatabaseVersion;
  }
  
  public function getTargetDatabaseVersion()
  {
    return $this->targetDatabaseVersion;
  }
}


class_alias(PreCheckMajorVersionUpgradeContext::class, 'Google_Service_SQLAdmin_PreCheckMajorVersionUpgradeContext');
