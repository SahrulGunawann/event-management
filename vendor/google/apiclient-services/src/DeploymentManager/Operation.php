<?php


namespace Google\Service\DeploymentManager;

class Operation extends \Google\Collection
{
  public const STATUS_PENDING = 'PENDING';
  public const STATUS_RUNNING = 'RUNNING';
  public const STATUS_DONE = 'DONE';
  protected $collection_key = 'warnings';
  
  public $clientOperationId;
  
  public $creationTimestamp;
  
  public $description;
  
  public $endTime;
  protected $errorType = OperationError::class;
  protected $errorDataType = '';
  protected $firewallPolicyRuleOperationMetadataType = FirewallPolicyRuleOperationMetadata::class;
  protected $firewallPolicyRuleOperationMetadataDataType = '';
  
  public $httpErrorMessage;
  
  public $httpErrorStatusCode;
  
  public $id;
  
  public $insertTime;
  protected $instancesBulkInsertOperationMetadataType = InstancesBulkInsertOperationMetadata::class;
  protected $instancesBulkInsertOperationMetadataDataType = '';
  
  public $kind;
  
  public $name;
  
  public $operationGroupId;
  
  public $operationType;
  
  public $progress;
  
  public $region;
  
  public $selfLink;
  
  public $selfLinkWithId;
  protected $setAutoscalerLinkOperationMetadataType = SetAutoscalerLinkOperationMetadata::class;
  protected $setAutoscalerLinkOperationMetadataDataType = '';
  protected $setCommonInstanceMetadataOperationMetadataType = SetCommonInstanceMetadataOperationMetadata::class;
  protected $setCommonInstanceMetadataOperationMetadataDataType = '';
  
  public $startTime;
  
  public $status;
  
  public $statusMessage;
  
  public $targetId;
  
  public $targetLink;
  
  public $user;
  protected $warningsType = OperationWarnings::class;
  protected $warningsDataType = 'array';
  
  public $zone;

  
  public function setClientOperationId($clientOperationId)
  {
    $this->clientOperationId = $clientOperationId;
  }
  
  public function getClientOperationId()
  {
    return $this->clientOperationId;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(OperationError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFirewallPolicyRuleOperationMetadata(FirewallPolicyRuleOperationMetadata $firewallPolicyRuleOperationMetadata)
  {
    $this->firewallPolicyRuleOperationMetadata = $firewallPolicyRuleOperationMetadata;
  }
  
  public function getFirewallPolicyRuleOperationMetadata()
  {
    return $this->firewallPolicyRuleOperationMetadata;
  }
  
  public function setHttpErrorMessage($httpErrorMessage)
  {
    $this->httpErrorMessage = $httpErrorMessage;
  }
  
  public function getHttpErrorMessage()
  {
    return $this->httpErrorMessage;
  }
  
  public function setHttpErrorStatusCode($httpErrorStatusCode)
  {
    $this->httpErrorStatusCode = $httpErrorStatusCode;
  }
  
  public function getHttpErrorStatusCode()
  {
    return $this->httpErrorStatusCode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setInstancesBulkInsertOperationMetadata(InstancesBulkInsertOperationMetadata $instancesBulkInsertOperationMetadata)
  {
    $this->instancesBulkInsertOperationMetadata = $instancesBulkInsertOperationMetadata;
  }
  
  public function getInstancesBulkInsertOperationMetadata()
  {
    return $this->instancesBulkInsertOperationMetadata;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperationGroupId($operationGroupId)
  {
    $this->operationGroupId = $operationGroupId;
  }
  
  public function getOperationGroupId()
  {
    return $this->operationGroupId;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setSetAutoscalerLinkOperationMetadata(SetAutoscalerLinkOperationMetadata $setAutoscalerLinkOperationMetadata)
  {
    $this->setAutoscalerLinkOperationMetadata = $setAutoscalerLinkOperationMetadata;
  }
  
  public function getSetAutoscalerLinkOperationMetadata()
  {
    return $this->setAutoscalerLinkOperationMetadata;
  }
  
  public function setSetCommonInstanceMetadataOperationMetadata(SetCommonInstanceMetadataOperationMetadata $setCommonInstanceMetadataOperationMetadata)
  {
    $this->setCommonInstanceMetadataOperationMetadata = $setCommonInstanceMetadataOperationMetadata;
  }
  
  public function getSetCommonInstanceMetadataOperationMetadata()
  {
    return $this->setCommonInstanceMetadataOperationMetadata;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setTargetLink($targetLink)
  {
    $this->targetLink = $targetLink;
  }
  
  public function getTargetLink()
  {
    return $this->targetLink;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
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


class_alias(Operation::class, 'Google_Service_DeploymentManager_Operation');
