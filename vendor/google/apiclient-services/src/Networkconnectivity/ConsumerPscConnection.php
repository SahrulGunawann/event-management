<?php


namespace Google\Service\Networkconnectivity;

class ConsumerPscConnection extends \Google\Model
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
  protected $dnsAutomationStatusType = DnsAutomationStatus::class;
  protected $dnsAutomationStatusDataType = '';
  protected $errorDataType = '';
  protected $errorInfoType = GoogleRpcErrorInfo::class;
  protected $errorInfoDataType = '';
  
  public $errorType;
  
  public $forwardingRule;
  
  public $gceOperation;
  
  public $ip;
  
  public $ipVersion;
  
  public $network;
  
  public $producerInstanceId;
  
  public $producerInstanceMetadata;
  
  public $project;
  
  public $pscConnectionId;
  
  public $selectedSubnetwork;
  
  public $serviceAttachmentUri;
  
  public $state;

  
  public function setDnsAutomationStatus(DnsAutomationStatus $dnsAutomationStatus)
  {
    $this->dnsAutomationStatus = $dnsAutomationStatus;
  }
  
  public function getDnsAutomationStatus()
  {
    return $this->dnsAutomationStatus;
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
  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setGceOperation($gceOperation)
  {
    $this->gceOperation = $gceOperation;
  }
  
  public function getGceOperation()
  {
    return $this->gceOperation;
  }
  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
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
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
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
  
  public function setServiceAttachmentUri($serviceAttachmentUri)
  {
    $this->serviceAttachmentUri = $serviceAttachmentUri;
  }
  
  public function getServiceAttachmentUri()
  {
    return $this->serviceAttachmentUri;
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


class_alias(ConsumerPscConnection::class, 'Google_Service_Networkconnectivity_ConsumerPscConnection');
