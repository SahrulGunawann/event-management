<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionResolutionInfo extends \Google\Model
{
  public const PRODUCT_UNSPECIFIED_PRODUCT = 'UNSPECIFIED_PRODUCT';
  public const PRODUCT_IP = 'IP';
  public const PRODUCT_APIGEE = 'APIGEE';
  public const PRODUCT_SECURITY = 'SECURITY';
  public const STATUS_PENDING_UNSPECIFIED = 'PENDING_UNSPECIFIED';
  public const STATUS_REJECTED = 'REJECTED';
  public const STATUS_LIFTED = 'LIFTED';
  public const STATUS_CANCELED = 'CANCELED';
  protected $auditType = EnterpriseCrmEventbusProtoSuspensionResolutionInfoAudit::class;
  protected $auditDataType = '';
  
  public $clientId;
  protected $cloudKmsConfigType = EnterpriseCrmEventbusProtoCloudKmsConfig::class;
  protected $cloudKmsConfigDataType = '';
  
  public $createdTimestamp;
  
  public $encryptedSuspensionResolutionInfo;
  
  public $eventExecutionInfoId;
  protected $externalTrafficType = EnterpriseCrmEventbusProtoExternalTraffic::class;
  protected $externalTrafficDataType = '';
  
  public $lastModifiedTimestamp;
  
  public $product;
  
  public $status;
  protected $suspensionConfigType = EnterpriseCrmEventbusProtoSuspensionConfig::class;
  protected $suspensionConfigDataType = '';
  
  public $suspensionId;
  
  public $taskNumber;
  
  public $workflowName;
  
  public $wrappedDek;

  
  public function setAudit(EnterpriseCrmEventbusProtoSuspensionResolutionInfoAudit $audit)
  {
    $this->audit = $audit;
  }
  
  public function getAudit()
  {
    return $this->audit;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCloudKmsConfig(EnterpriseCrmEventbusProtoCloudKmsConfig $cloudKmsConfig)
  {
    $this->cloudKmsConfig = $cloudKmsConfig;
  }
  
  public function getCloudKmsConfig()
  {
    return $this->cloudKmsConfig;
  }
  
  public function setCreatedTimestamp($createdTimestamp)
  {
    $this->createdTimestamp = $createdTimestamp;
  }
  
  public function getCreatedTimestamp()
  {
    return $this->createdTimestamp;
  }
  
  public function setEncryptedSuspensionResolutionInfo($encryptedSuspensionResolutionInfo)
  {
    $this->encryptedSuspensionResolutionInfo = $encryptedSuspensionResolutionInfo;
  }
  
  public function getEncryptedSuspensionResolutionInfo()
  {
    return $this->encryptedSuspensionResolutionInfo;
  }
  
  public function setEventExecutionInfoId($eventExecutionInfoId)
  {
    $this->eventExecutionInfoId = $eventExecutionInfoId;
  }
  
  public function getEventExecutionInfoId()
  {
    return $this->eventExecutionInfoId;
  }
  
  public function setExternalTraffic(EnterpriseCrmEventbusProtoExternalTraffic $externalTraffic)
  {
    $this->externalTraffic = $externalTraffic;
  }
  
  public function getExternalTraffic()
  {
    return $this->externalTraffic;
  }
  
  public function setLastModifiedTimestamp($lastModifiedTimestamp)
  {
    $this->lastModifiedTimestamp = $lastModifiedTimestamp;
  }
  
  public function getLastModifiedTimestamp()
  {
    return $this->lastModifiedTimestamp;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSuspensionConfig(EnterpriseCrmEventbusProtoSuspensionConfig $suspensionConfig)
  {
    $this->suspensionConfig = $suspensionConfig;
  }
  
  public function getSuspensionConfig()
  {
    return $this->suspensionConfig;
  }
  
  public function setSuspensionId($suspensionId)
  {
    $this->suspensionId = $suspensionId;
  }
  
  public function getSuspensionId()
  {
    return $this->suspensionId;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
  
  public function setWorkflowName($workflowName)
  {
    $this->workflowName = $workflowName;
  }
  
  public function getWorkflowName()
  {
    return $this->workflowName;
  }
  
  public function setWrappedDek($wrappedDek)
  {
    $this->wrappedDek = $wrappedDek;
  }
  
  public function getWrappedDek()
  {
    return $this->wrappedDek;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionResolutionInfo::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionResolutionInfo');
