<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoEventExecutionInfo extends \Google\Collection
{
  public const POST_METHOD_UNSPECIFIED = 'UNSPECIFIED';
  public const POST_METHOD_POST = 'POST';
  public const POST_METHOD_POST_TO_QUEUE = 'POST_TO_QUEUE';
  public const POST_METHOD_SCHEDULE = 'SCHEDULE';
  public const POST_METHOD_POST_BY_EVENT_CONFIG_ID = 'POST_BY_EVENT_CONFIG_ID';
  public const POST_METHOD_POST_WITH_EVENT_DETAILS = 'POST_WITH_EVENT_DETAILS';
  public const PRODUCT_UNSPECIFIED_PRODUCT = 'UNSPECIFIED_PRODUCT';
  public const PRODUCT_IP = 'IP';
  public const PRODUCT_APIGEE = 'APIGEE';
  public const PRODUCT_SECURITY = 'SECURITY';
  protected $collection_key = 'errors';
  
  public $clientId;
  protected $cloudLoggingDetailsType = EnterpriseCrmEventbusProtoCloudLoggingDetails::class;
  protected $cloudLoggingDetailsDataType = '';
  
  public $createTime;
  protected $errorCodeType = CrmlogErrorCode::class;
  protected $errorCodeDataType = '';
  protected $errorsType = EnterpriseCrmEventbusProtoErrorDetail::class;
  protected $errorsDataType = 'array';
  protected $eventExecutionDetailsType = EnterpriseCrmFrontendsEventbusProtoEventExecutionDetails::class;
  protected $eventExecutionDetailsDataType = '';
  
  public $eventExecutionInfoId;
  protected $executionTraceInfoType = EnterpriseCrmEventbusProtoExecutionTraceInfo::class;
  protected $executionTraceInfoDataType = '';
  
  public $integrationVersionUserLabel;
  
  public $lastModifiedTime;
  
  public $postMethod;
  
  public $product;
  protected $replayInfoType = EnterpriseCrmFrontendsEventbusProtoEventExecutionInfoReplayInfo::class;
  protected $replayInfoDataType = '';
  
  public $requestId;
  protected $requestParamsType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $requestParamsDataType = '';
  protected $responseParamsType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $responseParamsDataType = '';
  
  public $snapshotNumber;
  
  public $tenant;
  
  public $triggerId;
  
  public $workflowId;
  
  public $workflowName;
  
  public $workflowRetryBackoffIntervalSeconds;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCloudLoggingDetails(EnterpriseCrmEventbusProtoCloudLoggingDetails $cloudLoggingDetails)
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
  
  public function setErrorCode(CrmlogErrorCode $errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setEventExecutionDetails(EnterpriseCrmFrontendsEventbusProtoEventExecutionDetails $eventExecutionDetails)
  {
    $this->eventExecutionDetails = $eventExecutionDetails;
  }
  
  public function getEventExecutionDetails()
  {
    return $this->eventExecutionDetails;
  }
  
  public function setEventExecutionInfoId($eventExecutionInfoId)
  {
    $this->eventExecutionInfoId = $eventExecutionInfoId;
  }
  
  public function getEventExecutionInfoId()
  {
    return $this->eventExecutionInfoId;
  }
  
  public function setExecutionTraceInfo(EnterpriseCrmEventbusProtoExecutionTraceInfo $executionTraceInfo)
  {
    $this->executionTraceInfo = $executionTraceInfo;
  }
  
  public function getExecutionTraceInfo()
  {
    return $this->executionTraceInfo;
  }
  
  public function setIntegrationVersionUserLabel($integrationVersionUserLabel)
  {
    $this->integrationVersionUserLabel = $integrationVersionUserLabel;
  }
  
  public function getIntegrationVersionUserLabel()
  {
    return $this->integrationVersionUserLabel;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setPostMethod($postMethod)
  {
    $this->postMethod = $postMethod;
  }
  
  public function getPostMethod()
  {
    return $this->postMethod;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setReplayInfo(EnterpriseCrmFrontendsEventbusProtoEventExecutionInfoReplayInfo $replayInfo)
  {
    $this->replayInfo = $replayInfo;
  }
  
  public function getReplayInfo()
  {
    return $this->replayInfo;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRequestParams(EnterpriseCrmFrontendsEventbusProtoEventParameters $requestParams)
  {
    $this->requestParams = $requestParams;
  }
  
  public function getRequestParams()
  {
    return $this->requestParams;
  }
  
  public function setResponseParams(EnterpriseCrmFrontendsEventbusProtoEventParameters $responseParams)
  {
    $this->responseParams = $responseParams;
  }
  
  public function getResponseParams()
  {
    return $this->responseParams;
  }
  
  public function setSnapshotNumber($snapshotNumber)
  {
    $this->snapshotNumber = $snapshotNumber;
  }
  
  public function getSnapshotNumber()
  {
    return $this->snapshotNumber;
  }
  
  public function setTenant($tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setWorkflowId($workflowId)
  {
    $this->workflowId = $workflowId;
  }
  
  public function getWorkflowId()
  {
    return $this->workflowId;
  }
  
  public function setWorkflowName($workflowName)
  {
    $this->workflowName = $workflowName;
  }
  
  public function getWorkflowName()
  {
    return $this->workflowName;
  }
  
  public function setWorkflowRetryBackoffIntervalSeconds($workflowRetryBackoffIntervalSeconds)
  {
    $this->workflowRetryBackoffIntervalSeconds = $workflowRetryBackoffIntervalSeconds;
  }
  
  public function getWorkflowRetryBackoffIntervalSeconds()
  {
    return $this->workflowRetryBackoffIntervalSeconds;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoEventExecutionInfo::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoEventExecutionInfo');
