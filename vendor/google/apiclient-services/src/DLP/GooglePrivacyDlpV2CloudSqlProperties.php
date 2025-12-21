<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudSqlProperties extends \Google\Model
{
  
  public const DATABASE_ENGINE_DATABASE_ENGINE_UNKNOWN = 'DATABASE_ENGINE_UNKNOWN';
  
  public const DATABASE_ENGINE_DATABASE_ENGINE_MYSQL = 'DATABASE_ENGINE_MYSQL';
  
  public const DATABASE_ENGINE_DATABASE_ENGINE_POSTGRES = 'DATABASE_ENGINE_POSTGRES';
  protected $cloudSqlIamType = GooglePrivacyDlpV2CloudSqlIamCredential::class;
  protected $cloudSqlIamDataType = '';
  
  public $connectionName;
  
  public $databaseEngine;
  
  public $maxConnections;
  protected $usernamePasswordType = GooglePrivacyDlpV2SecretManagerCredential::class;
  protected $usernamePasswordDataType = '';

  
  public function setCloudSqlIam(GooglePrivacyDlpV2CloudSqlIamCredential $cloudSqlIam)
  {
    $this->cloudSqlIam = $cloudSqlIam;
  }
  
  public function getCloudSqlIam()
  {
    return $this->cloudSqlIam;
  }
  
  public function setConnectionName($connectionName)
  {
    $this->connectionName = $connectionName;
  }
  
  public function getConnectionName()
  {
    return $this->connectionName;
  }
  
  public function setDatabaseEngine($databaseEngine)
  {
    $this->databaseEngine = $databaseEngine;
  }
  
  public function getDatabaseEngine()
  {
    return $this->databaseEngine;
  }
  
  public function setMaxConnections($maxConnections)
  {
    $this->maxConnections = $maxConnections;
  }
  
  public function getMaxConnections()
  {
    return $this->maxConnections;
  }
  
  public function setUsernamePassword(GooglePrivacyDlpV2SecretManagerCredential $usernamePassword)
  {
    $this->usernamePassword = $usernamePassword;
  }
  
  public function getUsernamePassword()
  {
    return $this->usernamePassword;
  }
}


class_alias(GooglePrivacyDlpV2CloudSqlProperties::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudSqlProperties');
