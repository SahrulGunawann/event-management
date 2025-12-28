<?php


namespace Google\Service\Networkconnectivity;

class PscConnection extends \Google\Model
{
  
  public const ERROR_TYPE_CONNECTION_ERROR_TYPE_UNSPECIFIED = 'CONNECTION_ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_ERROR_INTERNAL = 'ERROR_INTERNAL';
  
  public const ERROR_TYPE_ERROR_CONSUMER_SIDE = 'ERROR_CONSUMER_SIDE';
  
  public const ERROR_TYPE_ERROR_PRODUCER_SIDE = 'ERROR_PRODUCER_SIDE';
  
  public const IP_VERSION_IP_VERSION_UNSPECIFIED = 'IP_VERSION_UNSPECIFIED';
  
  public const IP_VERSION_IPV4 = 'IPV4';
  
  public const IP_VERSION_IPV6 = 'IPV6';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CREATE_REPAIRING = 'CREATE_REPAIRING';
  
  public const STATE_DELETE_REPAIRING = 'DELETE_REPAIRING';
  
  public $consumerAddress;
  
  public $consumerForwardingRule;
  
  public $consumerTargetProject;
  protected $errorDataType = '';
  protected $errorInfoType = GoogleRpcErrorInfo::class;
  protected $errorInfoDataType = '';
  
  public $errorType;
  
  public $gceOperation;
  
  public $ipVersion;
  
  public $producerInstanceId;
  
  public $producerInstanceMetadata;
  
  public $pscConnectionId;
  
  public $selectedSubnetwork;
  
  public $serviceClass;
  
  public $state;

  
  public function setConsumerAddress($consumerAddress)
  {
    $this->consumerAddress = $consumerAddress;
  }
  
  public function getConsumerAddress()
  {
    return $this->consumerAddress;
  }
  
  public function setConsumerForwardingRule($consumerForwardingRule)
  {
    $this->consumerForwardingRule = $consumerForwardingRule;
  }
  
  public function getConsumerForwardingRule()
  {
    return $this->consumerForwardingRule;
  }
  
  public function setConsumerTargetProject($consumerTargetProject)
  {
    $this->consumerTargetProject = $consumerTargetProject;
  }
  
  public function getConsumerTargetProject()
  {
    return $this->consumerTargetProject;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setErrorInfo(GoogleRpcErrorInfo $errorInfo)
  {
    $this->errorInfo = $errorInfo;
  }
  
  public function getErrorInfo()
  {
    return $this->errorInfo;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
  
  public function setGceOperation($gceOperation)
  {
    $this->gceOperation = $gceOperation;
  }
  
  public function getGceOperation()
  {
    return $this->gceOperation;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setProducerInstanceId($producerInstanceId)
  {
    $this->producerInstanceId = $producerInstanceId;
  }
  
  public function getProducerInstanceId()
  {
    return $this->producerInstanceId;
  }
  
  public function setProducerInstanceMetadata($producerInstanceMetadata)
  {
    $this->producerInstanceMetadata = $producerInstanceMetadata;
  }
  
  public function getProducerInstanceMetadata()
  {
    return $this->producerInstanceMetadata;
  }
  
  public function setPscConnectionId($pscConnectionId)
  {
    $this->pscConnectionId = $pscConnectionId;
  }
  
  public function getPscConnectionId()
  {
    return $this->pscConnectionId;
  }
  
  public function setSelectedSubnetwork($selectedSubnetwork)
  {
    $this->selectedSubnetwork = $selectedSubnetwork;
  }
  
  public function getSelectedSubnetwork()
  {
    return $this->selectedSubnetwork;
  }
  
  public function setServiceClass($serviceClass)
  {
    $this->serviceClass = $serviceClass;
  }
  
  public function getServiceClass()
  {
    return $this->serviceClass;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PscConnection::class, 'Google_Service_Networkconnectivity_PscConnection');
