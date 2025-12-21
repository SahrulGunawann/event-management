<?php


namespace Google\Service\Compute;

class ServiceAttachmentConnectedEndpoint extends \Google\Collection
{
  
  public const STATUS_ACCEPTED = 'ACCEPTED';
  
  public const STATUS_CLOSED = 'CLOSED';
  
  public const STATUS_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_REJECTED = 'REJECTED';
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  protected $collection_key = 'natIps';
  
  public $consumerNetwork;
  
  public $endpoint;
  
  public $natIps;
  
  public $propagatedConnectionCount;
  
  public $pscConnectionId;
  
  public $status;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setNatIps($natIps)
  {
    $this->natIps = $natIps;
  }
  
  public function getNatIps()
  {
    return $this->natIps;
  }
  
  public function setPropagatedConnectionCount($propagatedConnectionCount)
  {
    $this->propagatedConnectionCount = $propagatedConnectionCount;
  }
  
  public function getPropagatedConnectionCount()
  {
    return $this->propagatedConnectionCount;
  }
  
  public function setPscConnectionId($pscConnectionId)
  {
    $this->pscConnectionId = $pscConnectionId;
  }
  
  public function getPscConnectionId()
  {
    return $this->pscConnectionId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ServiceAttachmentConnectedEndpoint::class, 'Google_Service_Compute_ServiceAttachmentConnectedEndpoint');
