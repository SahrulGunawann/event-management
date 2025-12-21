<?php


namespace Google\Service\BigQueryReservation;

class ReplicationStatus extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $lastErrorTime;
  
  public $lastReplicationTime;
  
  public $softFailoverStartTime;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setLastErrorTime($lastErrorTime)
  {
    $this->lastErrorTime = $lastErrorTime;
  }
  
  public function getLastErrorTime()
  {
    return $this->lastErrorTime;
  }
  
  public function setLastReplicationTime($lastReplicationTime)
  {
    $this->lastReplicationTime = $lastReplicationTime;
  }
  
  public function getLastReplicationTime()
  {
    return $this->lastReplicationTime;
  }
  
  public function setSoftFailoverStartTime($softFailoverStartTime)
  {
    $this->softFailoverStartTime = $softFailoverStartTime;
  }
  
  public function getSoftFailoverStartTime()
  {
    return $this->softFailoverStartTime;
  }
}


class_alias(ReplicationStatus::class, 'Google_Service_BigQueryReservation_ReplicationStatus');
