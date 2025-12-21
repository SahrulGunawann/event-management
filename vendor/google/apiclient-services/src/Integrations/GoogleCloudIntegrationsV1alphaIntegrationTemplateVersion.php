<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationTemplateVersion extends \Google\Collection
{
  protected $collection_key = 'triggerConfigs';
  
  public $createTime;
  
  public $databasePersistencePolicy;
  
  public $description;
  
  public $enableVariableMasking;
  protected $errorCatcherConfigsType = GoogleCloudIntegrationsV1alphaErrorCatcherConfig::class;
  protected $errorCatcherConfigsDataType = 'array';
  
  public $lastModifierEmail;
  
  public $name;
  
  public $parentIntegrationVersionId;
  
  public $snapshotNumber;
  
  public $status;
  protected $taskConfigsType = EnterpriseCrmFrontendsEventbusProtoTaskConfig::class;
  protected $taskConfigsDataType = 'array';
  protected $teardownType = EnterpriseCrmEventbusProtoTeardown::class;
  protected $teardownDataType = '';
  protected $templateParametersType = EnterpriseCrmFrontendsEventbusProtoWorkflowParameters::class;
  protected $templateParametersDataType = '';
  protected $triggerConfigsType = EnterpriseCrmFrontendsEventbusProtoTriggerConfig::class;
  protected $triggerConfigsDataType = 'array';
  
  public $updateTime;
  
  public $userLabel;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setLastModifierEmail($lastModifierEmail)
  {
    $this->lastModifierEmail = $lastModifierEmail;
  }
  
  public function getLastModifierEmail()
  {
    return $this->lastModifierEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentIntegrationVersionId($parentIntegrationVersionId)
  {
    $this->parentIntegrationVersionId = $parentIntegrationVersionId;
  }
  
  public function getParentIntegrationVersionId()
  {
    return $this->parentIntegrationVersionId;
  }
  
  public function setSnapshotNumber($snapshotNumber)
  {
    $this->snapshotNumber = $snapshotNumber;
  }
  
  public function getSnapshotNumber()
  {
    return $this->snapshotNumber;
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
  
  public function setTeardown(EnterpriseCrmEventbusProtoTeardown $teardown)
  {
    $this->teardown = $teardown;
  }
  
  public function getTeardown()
  {
    return $this->teardown;
  }
  
  public function setTemplateParameters(EnterpriseCrmFrontendsEventbusProtoWorkflowParameters $templateParameters)
  {
    $this->templateParameters = $templateParameters;
  }
  
  public function getTemplateParameters()
  {
    return $this->templateParameters;
  }
  
  public function setTriggerConfigs($triggerConfigs)
  {
    $this->triggerConfigs = $triggerConfigs;
  }
  
  public function getTriggerConfigs()
  {
    return $this->triggerConfigs;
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


class_alias(GoogleCloudIntegrationsV1alphaIntegrationTemplateVersion::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationTemplateVersion');
