<?php


namespace Google\Service\BeyondCorp;

class Tunnelv1ProtoTunnelerError extends \Google\Model
{
  
  public $err;
  
  public $retryable;

  
  public function setErr($err)
  {
    $this->err = $err;
  }
  
  public function getErr()
  {
    return $this->err;
  }
  
  public function setRetryable($retryable)
  {
    $this->retryable = $retryable;
  }
  
  public function getRetryable()
  {
    return $this->retryable;
  }
}


class_alias(Tunnelv1ProtoTunnelerError::class, 'Google_Service_BeyondCorp_Tunnelv1ProtoTunnelerError');
