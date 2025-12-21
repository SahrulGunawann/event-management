<?php


namespace Google\Service\Appengine;

class BasicScaling extends \Google\Model
{
  
  public $idleTimeout;
  
  public $maxInstances;

  
  public function setIdleTimeout($idleTimeout)
  {
    $this->idleTimeout = $idleTimeout;
  }
  
  public function getIdleTimeout()
  {
    return $this->idleTimeout;
  }
  
  public function setMaxInstances($maxInstances)
  {
    $this->maxInstances = $maxInstances;
  }
  
  public function getMaxInstances()
  {
    return $this->maxInstances;
  }
}


class_alias(BasicScaling::class, 'Google_Service_Appengine_BasicScaling');
