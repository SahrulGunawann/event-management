<?php


namespace Google\Service\Networkconnectivity;

class DnsAutomationStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING_CREATE = 'PENDING_CREATE';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PENDING_DELETE = 'PENDING_DELETE';
  
  public const STATE_CREATE_FAILED = 'CREATE_FAILED';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $fqdn;
  
  public $state;

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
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


class_alias(DnsAutomationStatus::class, 'Google_Service_Networkconnectivity_DnsAutomationStatus');
