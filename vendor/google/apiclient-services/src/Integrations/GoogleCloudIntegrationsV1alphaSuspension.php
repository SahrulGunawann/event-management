<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSuspension extends \Google\Model
{
  
  public const STATE_RESOLUTION_STATE_UNSPECIFIED = 'RESOLUTION_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_LIFTED = 'LIFTED';
  protected $approvalConfigType = GoogleCloudIntegrationsV1alphaSuspensionApprovalConfig::class;
  protected $approvalConfigDataType = '';
  protected $auditType = GoogleCloudIntegrationsV1alphaSuspensionAudit::class;
  protected $auditDataType = '';
  
  public $createTime;
  
  public $eventExecutionInfoId;
  
  public $integration;
  
  public $lastModifyTime;
  
  public $name;
  
  public $state;
  protected $suspensionConfigType = EnterpriseCrmEventbusProtoSuspensionConfig::class;
  protected $suspensionConfigDataType = '';
  
  public $taskId;

  
  public function setApprovalConfig(GoogleCloudIntegrationsV1alphaSuspensionApprovalConfig $approvalConfig)
  {
    $this->approvalConfig = $approvalConfig;
  }
  
  public function getApprovalConfig()
  {
    return $this->approvalConfig;
  }
  
  public function setAudit(GoogleCloudIntegrationsV1alphaSuspensionAudit $audit)
  {
    $this->audit = $audit;
  }
  
  public function getAudit()
  {
    return $this->audit;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEventExecutionInfoId($eventExecutionInfoId)
  {
    $this->eventExecutionInfoId = $eventExecutionInfoId;
  }
  
  public function getEventExecutionInfoId()
  {
    return $this->eventExecutionInfoId;
  }
  
  public function setIntegration($integration)
  {
    $this->integration = $integration;
  }
  
  public function getIntegration()
  {
    return $this->integration;
  }
  
  public function setLastModifyTime($lastModifyTime)
  {
    $this->lastModifyTime = $lastModifyTime;
  }
  
  public function getLastModifyTime()
  {
    return $this->lastModifyTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSuspensionConfig(EnterpriseCrmEventbusProtoSuspensionConfig $suspensionConfig)
  {
    $this->suspensionConfig = $suspensionConfig;
  }
  
  public function getSuspensionConfig()
  {
    return $this->suspensionConfig;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSuspension::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSuspension');
