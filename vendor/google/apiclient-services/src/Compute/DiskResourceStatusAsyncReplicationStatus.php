<?php


namespace Google\Service\Compute;

class DiskResourceStatusAsyncReplicationStatus extends \Google\Model
{
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_STARTING = 'STARTING';
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(DiskResourceStatusAsyncReplicationStatus::class, 'Google_Service_Compute_DiskResourceStatusAsyncReplicationStatus');
