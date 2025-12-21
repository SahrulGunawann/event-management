<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecution extends \Google\Collection
{
  
  public const EXECUTION_METHOD_EXECUTION_METHOD_UNSPECIFIED = 'EXECUTION_METHOD_UNSPECIFIED';
  
  public const EXECUTION_METHOD_POST = 'POST';
  
  public const EXECUTION_METHOD_POST_TO_QUEUE = 'POST_TO_QUEUE';
  
  public const EXECUTION_METHOD_SCHEDULE = 'SCHEDULE';
  
  public const INTEGRATION_VERSION_STATE_INTEGRATION_STATE_UNSPECIFIED = 'INTEGRATION_STATE_UNSPECIFIED';
  
  public const INTEGRATION_VERSION_STATE_DRAFT = 'DRAFT';
  
  public const INTEGRATION_VERSION_STATE_ACTIVE = 'ACTIVE';
  
  public const INTEGRATION_VERSION_STATE_ARCHIVED = 'ARCHIVED';
  
  public const INTEGRATION_VERSION_STATE_SNAPSHOT = 'SNAPSHOT';
  protected $collection_key = 'responseParams';
  
  public $cloudKmsKey;
  protected $cloudLoggingDetailsType = GoogleCloudIntegrationsV1alphaCloudLoggingDetails::class;
  protected $cloudLoggingDetailsDataType = '';
  
  public $createTime;
  protected $directSubExecutionsType = GoogleCloudIntegrationsV1alphaExecution::class;
  protected $directSubExecutionsDataType = 'array';
  protected $eventExecutionDetailsType = EnterpriseCrmEventbusProtoEventExecutionDetails::class;
  protected $eventExecutionDetailsDataType = '';
  protected $executionDetailsType = GoogleCloudIntegrationsV1alphaExecutionDetails::class;
  protected $executionDetailsDataType = '';
  
  public $executionMethod;
  
  public $integrationVersionState;
  
  public $name;
  protected $replayInfoType = GoogleCloudIntegrationsV1alphaExecutionReplayInfo::class;
  protected $replayInfoDataType = '';
  protected $requestParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $requestParametersDataType = 'map';
  protected $requestParamsType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
  protected $requestParamsDataType = 'array';
  protected $responseParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $responseParametersDataType = 'map';
  protected $responseParamsType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
  protected $responseParamsDataType = 'array';
  
  public $snapshotNumber;
  
  public $triggerId;
  
  public $updateTime;

  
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
  
  public function setDirectSubExecutions($directSubExecutions)
  {
    $this->directSubExecutions = $directSubExecutions;
  }
  
  public function getDirectSubExecutions()
  {
    return $this->directSubExecutions;
  }
  
  public function setEventExecutionDetails(EnterpriseCrmEventbusProtoEventExecutionDetails $eventExecutionDetails)
  {
    $this->eventExecutionDetails = $eventExecutionDetails;
  }
  
  public function getEventExecutionDetails()
  {
    return $this->eventExecutionDetails;
  }
  
  public function setExecutionDetails(GoogleCloudIntegrationsV1alphaExecutionDetails $executionDetails)
  {
    $this->executionDetails = $executionDetails;
  }
  
  public function getExecutionDetails()
  {
    return $this->executionDetails;
  }
  
  public function setExecutionMethod($executionMethod)
  {
    $this->executionMethod = $executionMethod;
  }
  
  public function getExecutionMethod()
  {
    return $this->executionMethod;
  }
  
  public function setIntegrationVersionState($integrationVersionState)
  {
    $this->integrationVersionState = $integrationVersionState;
  }
  
  public function getIntegrationVersionState()
  {
    return $this->integrationVersionState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReplayInfo(GoogleCloudIntegrationsV1alphaExecutionReplayInfo $replayInfo)
  {
    $this->replayInfo = $replayInfo;
  }
  
  public function getReplayInfo()
  {
    return $this->replayInfo;
  }
  
  public function setRequestParameters($requestParameters)
  {
    $this->requestParameters = $requestParameters;
  }
  
  public function getRequestParameters()
  {
    return $this->requestParameters;
  }
  
  public function setRequestParams($requestParams)
  {
    $this->requestParams = $requestParams;
  }
  
  public function getRequestParams()
  {
    return $this->requestParams;
  }
  
  public function setResponseParameters($responseParameters)
  {
    $this->responseParameters = $responseParameters;
  }
  
  public function getResponseParameters()
  {
    return $this->responseParameters;
  }
  
  public function setResponseParams($responseParams)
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


class_alias(GoogleCloudIntegrationsV1alphaExecution::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecution');
