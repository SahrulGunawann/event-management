<?php


namespace Google\Service\Compute;

class BackendServiceConnectionTrackingPolicy extends \Google\Model
{
  public const CONNECTION_PERSISTENCE_ON_UNHEALTHY_BACKENDS_ALWAYS_PERSIST = 'ALWAYS_PERSIST';
  public const CONNECTION_PERSISTENCE_ON_UNHEALTHY_BACKENDS_DEFAULT_FOR_PROTOCOL = 'DEFAULT_FOR_PROTOCOL';
  public const CONNECTION_PERSISTENCE_ON_UNHEALTHY_BACKENDS_NEVER_PERSIST = 'NEVER_PERSIST';
  public const TRACKING_MODE_INVALID_TRACKING_MODE = 'INVALID_TRACKING_MODE';
  public const TRACKING_MODE_PER_CONNECTION = 'PER_CONNECTION';
  public const TRACKING_MODE_PER_SESSION = 'PER_SESSION';
  
  public $connectionPersistenceOnUnhealthyBackends;
  
  public $enableStrongAffinity;
  
  public $idleTimeoutSec;
  
  public $trackingMode;

  
  public function setConnectionPersistenceOnUnhealthyBackends($connectionPersistenceOnUnhealthyBackends)
  {
    $this->connectionPersistenceOnUnhealthyBackends = $connectionPersistenceOnUnhealthyBackends;
  }
  
  public function getConnectionPersistenceOnUnhealthyBackends()
  {
    return $this->connectionPersistenceOnUnhealthyBackends;
  }
  
  public function setEnableStrongAffinity($enableStrongAffinity)
  {
    $this->enableStrongAffinity = $enableStrongAffinity;
  }
  
  public function getEnableStrongAffinity()
  {
    return $this->enableStrongAffinity;
  }
  
  public function setIdleTimeoutSec($idleTimeoutSec)
  {
    $this->idleTimeoutSec = $idleTimeoutSec;
  }
  
  public function getIdleTimeoutSec()
  {
    return $this->idleTimeoutSec;
  }
  
  public function setTrackingMode($trackingMode)
  {
    $this->trackingMode = $trackingMode;
  }
  
  public function getTrackingMode()
  {
    return $this->trackingMode;
  }
}


class_alias(BackendServiceConnectionTrackingPolicy::class, 'Google_Service_Compute_BackendServiceConnectionTrackingPolicy');
