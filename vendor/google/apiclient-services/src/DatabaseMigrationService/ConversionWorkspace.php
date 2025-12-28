<?php


namespace Google\Service\DatabaseMigrationService;

class ConversionWorkspace extends \Google\Model
{
  
  public const DESTINATION_PROVIDER_DATABASE_PROVIDER_UNSPECIFIED = 'DATABASE_PROVIDER_UNSPECIFIED';
  
  public const DESTINATION_PROVIDER_CLOUDSQL = 'CLOUDSQL';
  
  public const DESTINATION_PROVIDER_RDS = 'RDS';
  
  public const DESTINATION_PROVIDER_AURORA = 'AURORA';
  
  public const DESTINATION_PROVIDER_ALLOYDB = 'ALLOYDB';
  
  public const DESTINATION_PROVIDER_AZURE_DATABASE = 'AZURE_DATABASE';
  
  public const SOURCE_PROVIDER_DATABASE_PROVIDER_UNSPECIFIED = 'DATABASE_PROVIDER_UNSPECIFIED';
  
  public const SOURCE_PROVIDER_CLOUDSQL = 'CLOUDSQL';
  
  public const SOURCE_PROVIDER_RDS = 'RDS';
  
  public const SOURCE_PROVIDER_AURORA = 'AURORA';
  
  public const SOURCE_PROVIDER_ALLOYDB = 'ALLOYDB';
  
  public const SOURCE_PROVIDER_AZURE_DATABASE = 'AZURE_DATABASE';
  
  public $createTime;
  protected $destinationType = DatabaseEngineInfo::class;
  protected $destinationDataType = '';
  
  public $destinationProvider;
  
  public $displayName;
  
  public $globalSettings;
  
  public $hasUncommittedChanges;
  
  public $latestCommitId;
  
  public $latestCommitTime;
  
  public $name;
  protected $sourceType = DatabaseEngineInfo::class;
  protected $sourceDataType = '';
  
  public $sourceProvider;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestination(DatabaseEngineInfo $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDestinationProvider($destinationProvider)
  {
    $this->destinationProvider = $destinationProvider;
  }
  
  public function getDestinationProvider()
  {
    return $this->destinationProvider;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGlobalSettings($globalSettings)
  {
    $this->globalSettings = $globalSettings;
  }
  
  public function getGlobalSettings()
  {
    return $this->globalSettings;
  }
  
  public function setHasUncommittedChanges($hasUncommittedChanges)
  {
    $this->hasUncommittedChanges = $hasUncommittedChanges;
  }
  
  public function getHasUncommittedChanges()
  {
    return $this->hasUncommittedChanges;
  }
  
  public function setLatestCommitId($latestCommitId)
  {
    $this->latestCommitId = $latestCommitId;
  }
  
  public function getLatestCommitId()
  {
    return $this->latestCommitId;
  }
  
  public function setLatestCommitTime($latestCommitTime)
  {
    $this->latestCommitTime = $latestCommitTime;
  }
  
  public function getLatestCommitTime()
  {
    return $this->latestCommitTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource(DatabaseEngineInfo $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourceProvider($sourceProvider)
  {
    $this->sourceProvider = $sourceProvider;
  }
  
  public function getSourceProvider()
  {
    return $this->sourceProvider;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConversionWorkspace::class, 'Google_Service_DatabaseMigrationService_ConversionWorkspace');
