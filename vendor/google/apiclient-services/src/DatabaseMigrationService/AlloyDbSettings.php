<?php


namespace Google\Service\DatabaseMigrationService;

class AlloyDbSettings extends \Google\Model
{
  
  public const DATABASE_VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const DATABASE_VERSION_POSTGRES_18 = 'POSTGRES_18';
  
  public $databaseVersion;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $initialUserType = UserPassword::class;
  protected $initialUserDataType = '';
  
  public $labels;
  protected $primaryInstanceSettingsType = PrimaryInstanceSettings::class;
  protected $primaryInstanceSettingsDataType = '';
  
  public $vpcNetwork;

  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setInitialUser(UserPassword $initialUser)
  {
    $this->initialUser = $initialUser;
  }
  
  public function getInitialUser()
  {
    return $this->initialUser;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPrimaryInstanceSettings(PrimaryInstanceSettings $primaryInstanceSettings)
  {
    $this->primaryInstanceSettings = $primaryInstanceSettings;
  }
  
  public function getPrimaryInstanceSettings()
  {
    return $this->primaryInstanceSettings;
  }
  
  public function setVpcNetwork($vpcNetwork)
  {
    $this->vpcNetwork = $vpcNetwork;
  }
  
  public function getVpcNetwork()
  {
    return $this->vpcNetwork;
  }
}


class_alias(AlloyDbSettings::class, 'Google_Service_DatabaseMigrationService_AlloyDbSettings');
