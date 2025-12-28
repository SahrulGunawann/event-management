<?php


namespace Google\Service\Dataproc;

class LifecycleConfig extends \Google\Model
{
  
  public $autoDeleteTime;
  
  public $autoDeleteTtl;
  
  public $autoStopTime;
  
  public $autoStopTtl;
  
  public $idleDeleteTtl;
  
  public $idleStartTime;
  
  public $idleStopTtl;

  
  public function setAutoDeleteTime($autoDeleteTime)
  {
    $this->autoDeleteTime = $autoDeleteTime;
  }
  
  public function getAutoDeleteTime()
  {
    return $this->autoDeleteTime;
  }
  
  public function setAutoDeleteTtl($autoDeleteTtl)
  {
    $this->autoDeleteTtl = $autoDeleteTtl;
  }
  
  public function getAutoDeleteTtl()
  {
    return $this->autoDeleteTtl;
  }
  
  public function setAutoStopTime($autoStopTime)
  {
    $this->autoStopTime = $autoStopTime;
  }
  
  public function getAutoStopTime()
  {
    return $this->autoStopTime;
  }
  
  public function setAutoStopTtl($autoStopTtl)
  {
    $this->autoStopTtl = $autoStopTtl;
  }
  
  public function getAutoStopTtl()
  {
    return $this->autoStopTtl;
  }
  
  public function setIdleDeleteTtl($idleDeleteTtl)
  {
    $this->idleDeleteTtl = $idleDeleteTtl;
  }
  
  public function getIdleDeleteTtl()
  {
    return $this->idleDeleteTtl;
  }
  
  public function setIdleStartTime($idleStartTime)
  {
    $this->idleStartTime = $idleStartTime;
  }
  
  public function getIdleStartTime()
  {
    return $this->idleStartTime;
  }
  
  public function setIdleStopTtl($idleStopTtl)
  {
    $this->idleStopTtl = $idleStopTtl;
  }
  
  public function getIdleStopTtl()
  {
    return $this->idleStopTtl;
  }
}


class_alias(LifecycleConfig::class, 'Google_Service_Dataproc_LifecycleConfig');
