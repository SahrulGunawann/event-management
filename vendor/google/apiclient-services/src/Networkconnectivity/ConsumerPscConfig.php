<?php


namespace Google\Service\Networkconnectivity;

class ConsumerPscConfig extends \Google\Model
{
  
  public const IP_VERSION_IP_VERSION_UNSPECIFIED = 'IP_VERSION_UNSPECIFIED';
  
  public const IP_VERSION_IPV4 = 'IPV4';
  
  public const IP_VERSION_IPV6 = 'IPV6';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_VALID = 'VALID';
  
  public const STATE_CONNECTION_POLICY_MISSING = 'CONNECTION_POLICY_MISSING';
  
  public const STATE_POLICY_LIMIT_REACHED = 'POLICY_LIMIT_REACHED';
  
  public const STATE_CONSUMER_INSTANCE_PROJECT_NOT_ALLOWLISTED = 'CONSUMER_INSTANCE_PROJECT_NOT_ALLOWLISTED';
  
  public $consumerInstanceProject;
  
  public $disableGlobalAccess;
  
  public $ipVersion;
  
  public $network;
  
  public $producerInstanceId;
  
  public $producerInstanceMetadata;
  
  public $project;
  
  public $serviceAttachmentIpAddressMap;
  
  public $state;

  
  public function setConsumerInstanceProject($consumerInstanceProject)
  {
    $this->consumerInstanceProject = $consumerInstanceProject;
  }
  
  public function getConsumerInstanceProject()
  {
    return $this->consumerInstanceProject;
  }
  
  public function setDisableGlobalAccess($disableGlobalAccess)
  {
    $this->disableGlobalAccess = $disableGlobalAccess;
  }
  
  public function getDisableGlobalAccess()
  {
    return $this->disableGlobalAccess;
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
  
  public function setServiceAttachmentIpAddressMap($serviceAttachmentIpAddressMap)
  {
    $this->serviceAttachmentIpAddressMap = $serviceAttachmentIpAddressMap;
  }
  
  public function getServiceAttachmentIpAddressMap()
  {
    return $this->serviceAttachmentIpAddressMap;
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


class_alias(ConsumerPscConfig::class, 'Google_Service_Networkconnectivity_ConsumerPscConfig');
