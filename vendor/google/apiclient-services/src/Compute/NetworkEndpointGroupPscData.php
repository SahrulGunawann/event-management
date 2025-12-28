<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupPscData extends \Google\Model
{
  
  public const PSC_CONNECTION_STATUS_ACCEPTED = 'ACCEPTED';
  
  public const PSC_CONNECTION_STATUS_CLOSED = 'CLOSED';
  
  public const PSC_CONNECTION_STATUS_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const PSC_CONNECTION_STATUS_PENDING = 'PENDING';
  
  public const PSC_CONNECTION_STATUS_REJECTED = 'REJECTED';
  public const PSC_CONNECTION_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public $consumerPscAddress;
  
  public $producerPort;
  
  public $pscConnectionId;
  
  public $pscConnectionStatus;

  
  public function setConsumerPscAddress($consumerPscAddress)
  {
    $this->consumerPscAddress = $consumerPscAddress;
  }
  
  public function getConsumerPscAddress()
  {
    return $this->consumerPscAddress;
  }
  
  public function setProducerPort($producerPort)
  {
    $this->producerPort = $producerPort;
  }
  
  public function getProducerPort()
  {
    return $this->producerPort;
  }
  
  public function setPscConnectionId($pscConnectionId)
  {
    $this->pscConnectionId = $pscConnectionId;
  }
  
  public function getPscConnectionId()
  {
    return $this->pscConnectionId;
  }
  
  public function setPscConnectionStatus($pscConnectionStatus)
  {
    $this->pscConnectionStatus = $pscConnectionStatus;
  }
  
  public function getPscConnectionStatus()
  {
    return $this->pscConnectionStatus;
  }
}


class_alias(NetworkEndpointGroupPscData::class, 'Google_Service_Compute_NetworkEndpointGroupPscData');
