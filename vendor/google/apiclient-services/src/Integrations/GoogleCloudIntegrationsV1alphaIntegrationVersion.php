<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationVersion extends \Google\Collection
{
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_POLICY_UNSPECIFIED = 'DATABASE_PERSISTENCE_POLICY_UNSPECIFIED';
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_DISABLED = 'DATABASE_PERSISTENCE_DISABLED';
  
  public const DATABASE_PERSISTENCE_POLICY_DATABASE_PERSISTENCE_ASYNC = 'DATABASE_PERSISTENCE_ASYNC';
  public const ORIGIN_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ORIGIN_UI = 'UI';
  
  public const ORIGIN_PIPER_V2 = 'PIPER_V2';
  
  public const ORIGIN_PIPER_V3 = 'PIPER_V3';
  
  public const ORIGIN_APPLICATION_IP_PROVISIONING = 'APPLICATION_IP_PROVISIONING';
  
  public const ORIGIN_TEST_CASE = 'TEST_CASE';
  
  public const STATE_INTEGRATION_STATE_UNSPECIFIED = 'INTEGRATION_STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ARCHIVED = 'ARCHIVED';
  
  public const STATE_SNAPSHOT = 'SNAPSHOT';
  public const STATUS_UNKNOWN = 'UNKNOWN';
  public const STATUS_DRAFT = 'DRAFT';
  public const STATUS_ACTIVE = 'ACTIVE';
  public const STATUS_ARCHIVED = 'ARCHIVED';
  public const STATUS_SNAPSHOT = 'SNAPSHOT';
  protected $collection_key = 'triggerConfigsInternal';
  
  public $cloudKmsKey;
  protected $cloudLoggingDetailsType = GoogleCloudIntegrationsV1alphaCloudLoggingDetails::class;
  protected $cloudLoggingDetailsDataType = '';
  
  public $createTime;
  
  public $createdFromTemplate;
  
  public $databasePersistencePolicy;
  
  public $description;
  
  public $enableVariableMasking;
  protected $errorCatcherConfigsType = GoogleCloudIntegrationsV1alphaErrorCatcherConfig::class;
  protected $errorCatcherConfigsDataType = 'array';
  protected $integrationConfigParametersType = GoogleCloudIntegrationsV1alphaIntegrationConfigParameter::class;
  protected $integrationConfigParametersDataType = 'array';
  protected $integrationParametersType = GoogleCloudIntegrationsV1alphaIntegrationParameter::class;
  protected $integrationParametersDataType = 'array';
  protected $integrationParametersInternalType = EnterpriseCrmFrontendsEventbusProtoWorkflowParameters::class;
  protected $integrationParametersInternalDataType = '';
  
  public $lastModifierEmail;
  
  public $lockHolder;
  
  public $name;
  
  public $origin;
  
  public $parentTemplateId;
  
  public $runAsServiceAccount;
  
  public $snapshotNumber;
  
  public $state;
  
  public $status;
  protected $taskConfigsType = GoogleCloudIntegrationsV1alphaTaskConfig::class;
  protected $taskConfigsDataType = 'array';
  protected $taskConfigsInternalType = EnterpriseCrmFrontendsEventbusProtoTaskConfig::class;
  protected $taskConfigsInternalDataType = 'array';
  protected $teardownType = EnterpriseCrmEventbusProtoTeardown::class;
  protected $teardownDataType = '';
  protected $triggerConfigsType = GoogleCloudIntegrationsV1alphaTriggerConfig::class;
  protected $triggerConfigsDataType = 'array';
  protected $triggerConfigsInternalType = EnterpriseCrmFrontendsEventbusProtoTriggerConfig::class;
  protected $triggerConfigsInternalDataType = 'array';
  
  public $updateTime;
  
  public $userLabel;

  
  public function setCloudKmsKey($cloudKmsKey)
  {
    $this->cloudKmsKey = $cloudKmsKey;
  }
  
  public function getCloudKmsKey()
  {
    return $this->cloudKmsKey;
  }
  
  public function setCloudLoggingDetails(GoogleCloudIntegrationsV1alphaCloudLoggingDetails $cloudLoggingDetails)
  {
    $this->cloudLoggingDetails = $cloudLoggingDetails;
  }
  
  public function getCloudLoggingDetails()
  {
    return $this->cloudLoggingDetails;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatedFromTemplate($createdFromTemplate)
  {
    $this->createdFromTemplate = $createdFromTemplate;
  }
  
  public function getCreatedFromTemplate()
  {
    return $this->createdFromTemplate;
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
  
  public function setEnableVariableMasking($enableVariableMasking)
  {
    $this->enableVariableMasking = $enableVariableMasking;
  }
  
  public function getEnableVariableMasking()
  {
    return $this->enableVariableMasking;
  }
  
  public function setErrorCatcherConfigs($errorCatcherConfigs)
  {
    $this->errorCatcherConfigs = $errorCatcherConfigs;
  }
  
  public function getErrorCatcherConfigs()
  {
    return $this->errorCatcherConfigs;
  }
  
  public function setIntegrationConfigParameters($integrationConfigParameters)
  {
    $this->integrationConfigParameters = $integrationConfigParameters;
  }
  
  public function getIntegrationConfigParameters()
  {
    return $this->integrationConfigParameters;
  }
  
  public function setIntegrationParameters($integrationParameters)
  {
    $this->integrationParameters = $integrationParameters;
  }
  
  public function getIntegrationParameters()
  {
    return $this->integrationParameters;
  }
  
  public function setIntegrationParametersInternal(EnterpriseCrmFrontendsEventbusProtoWorkflowParameters $integrationParametersInternal)
  {
    $this->integrationParametersInternal = $integrationParametersInternal;
  }
  
  public function getIntegrationParametersInternal()
  {
    return $this->integrationParametersInternal;
  }
  
  public function setLastModifierEmail($lastModifierEmail)
  {
    $this->lastModifierEmail = $lastModifierEmail;
  }
  
  public function getLastModifierEmail()
  {
    return $this->lastModifierEmail;
  }
  
  public function setLockHolder($lockHolder)
  {
    $this->lockHolder = $lockHolder;
  }
  
  public function getLockHolder()
  {
    return $this->lockHolder;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setParentTemplateId($parentTemplateId)
  {
    $this->parentTemplateId = $parentTemplateId;
  }
  
  public function getParentTemplateId()
  {
    return $this->parentTemplateId;
  }
  
  public function setRunAsServiceAccount($runAsServiceAccount)
  {
    $this->runAsServiceAccount = $runAsServiceAccount;
  }
  
  public function getRunAsServiceAccount()
  {
    return $this->runAsServiceAccount;
  }
  
  public function setSnapshotNumber($snapshotNumber)
  {
    $this->snapshotNumber = $snapshotNumber;
  }
  
  public function getSnapshotNumber()
  {
    return $this->snapshotNumber;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTaskConfigs($taskConfigs)
  {
    $this->taskConfigs = $taskConfigs;
  }
  
  public function getTaskConfigs()
  {
    return $this->taskConfigs;
  }
  
  public function setTaskConfigsInternal($taskConfigsInternal)
  {
    $this->taskConfigsInternal = $taskConfigsInternal;
  }
  
  public function getTaskConfigsInternal()
  {
    return $this->taskConfigsInternal;
  }
  
  public function setTeardown(EnterpriseCrmEventbusProtoTeardown $teardown)
  {
    $this->teardown = $teardown;
  }
  
  public function getTeardown()
  {
    return $this->teardown;
  }
  
  public function setTriggerConfigs($triggerConfigs)
  {
    $this->triggerConfigs = $triggerConfigs;
  }
  
  public function getTriggerConfigs()
  {
    return $this->triggerConfigs;
  }
  
  public function setTriggerConfigsInternal($triggerConfigsInternal)
  {
    $this->triggerConfigsInternal = $triggerConfigsInternal;
  }
  
  public function getTriggerConfigsInternal()
  {
    return $this->triggerConfigsInternal;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserLabel($userLabel)
  {
    $this->userLabel = $userLabel;
  }
  
  public function getUserLabel()
  {
    return $this->userLabel;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationVersion::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationVersion');
