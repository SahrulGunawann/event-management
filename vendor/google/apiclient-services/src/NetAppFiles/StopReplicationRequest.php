<?php


namespace Google\Service\NetAppFiles;

class StopReplicationRequest extends \Google\Model
{
  
  public $force;

  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
}


class_alias(StopReplicationRequest::class, 'Google_Service_NetAppFiles_StopReplicationRequest');
