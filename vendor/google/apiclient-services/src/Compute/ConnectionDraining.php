<?php


namespace Google\Service\Compute;

class ConnectionDraining extends \Google\Model
{
  
  public $drainingTimeoutSec;

  
  public function setDrainingTimeoutSec($drainingTimeoutSec)
  {
    $this->drainingTimeoutSec = $drainingTimeoutSec;
  }
  
  public function getDrainingTimeoutSec()
  {
    return $this->drainingTimeoutSec;
  }
}


class_alias(ConnectionDraining::class, 'Google_Service_Compute_ConnectionDraining');
