<?php


namespace Google\Service\Dns;

class Operation extends \Google\Model
{
  public const STATUS_pending = 'pending';
  public const STATUS_done = 'done';
  protected $dnsKeyContextType = OperationDnsKeyContext::class;
  protected $dnsKeyContextDataType = '';
  
  public $id;
  
  public $kind;
  
  public $startTime;
  
  public $status;
  
  public $type;
  
  public $user;
  protected $zoneContextType = OperationManagedZoneContext::class;
  protected $zoneContextDataType = '';

  
  public function setDnsKeyContext(OperationDnsKeyContext $dnsKeyContext)
  {
    $this->dnsKeyContext = $dnsKeyContext;
  }
  
  public function getDnsKeyContext()
  {
    return $this->dnsKeyContext;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setZoneContext(OperationManagedZoneContext $zoneContext)
  {
    $this->zoneContext = $zoneContext;
  }
  
  public function getZoneContext()
  {
    return $this->zoneContext;
  }
}


class_alias(Operation::class, 'Google_Service_Dns_Operation');
