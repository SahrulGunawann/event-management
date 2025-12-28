<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTestCase extends \Google\Collection
{
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_POLICY_UNSPECIFIED = 'DATABASE_PERSISTENCE_POLICY_UNSPECIFIED';
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_DISABLED = 'DATABASE_PERSISTENCE_DISABLED';
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_ASYNC = 'DATABASE_PERSISTENCE_ASYNC';
  protected $collection_key = 'testTaskConfigs';
  
  public $createTime;
  
  public $creatorEmail;
  
  public $databasePersistencePolicy;
  
  public $description;
  
  public $displayName;
  
  public $lastModifierEmail;
  
  public $lockHolderEmail;
  
  public $name;
  protected $testInputParametersType = GoogleCloudIntegrationsV1alphaIntegrationParameter::class;
  protected $testInputParametersDataType = 'array';
  protected $testTaskConfigsType = GoogleCloudIntegrationsV1alphaTestTaskConfig::class;
  protected $testTaskConfigsDataType = 'array';
  protected $triggerConfigType = GoogleCloudIntegrationsV1alphaTriggerConfig::class;
  protected $triggerConfigDataType = '';
  
  public $triggerId;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorEmail($creatorEmail)
  {
    $this->creatorEmail = $creatorEmail;
  }
  
  public function getCreatorEmail()
  {
    return $this->creatorEmail;
  }
  
  public function setDatabasePersistencePolicy($databasePersistencePolicy)
  {
    $this->databasePersistencePolicy = $databasePersistencePolicy;
  }
  
  public function getDatabasePersistencePolicy()
  {
    return $this->databasePersistencePolicy;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLastModifierEmail($lastModifierEmail)
  {
    $this->lastModifierEmail = $lastModifierEmail;
  }
  
  public function getLastModifierEmail()
  {
    return $this->lastModifierEmail;
  }
  
  public function setLockHolderEmail($lockHolderEmail)
  {
    $this->lockHolderEmail = $lockHolderEmail;
  }
  
  public function getLockHolderEmail()
  {
    return $this->lockHolderEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestInputParameters($testInputParameters)
  {
    $this->testInputParameters = $testInputParameters;
  }
  
  public function getTestInputParameters()
  {
    return $this->testInputParameters;
  }
  
  public function setTestTaskConfigs($testTaskConfigs)
  {
    $this->testTaskConfigs = $testTaskConfigs;
  }
  
  public function getTestTaskConfigs()
  {
    return $this->testTaskConfigs;
  }
  
  public function setTriggerConfig(GoogleCloudIntegrationsV1alphaTriggerConfig $triggerConfig)
  {
    $this->triggerConfig = $triggerConfig;
  }
  
  public function getTriggerConfig()
  {
    return $this->triggerConfig;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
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


class_alias(GoogleCloudIntegrationsV1alphaTestCase::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTestCase');
