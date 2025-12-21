<?php


namespace Google\Service\Compute;

class BfdPacket extends \Google\Model
{
  public const DIAGNOSTIC_ADMINISTRATIVELY_DOWN = 'ADMINISTRATIVELY_DOWN';
  public const DIAGNOSTIC_CONCATENATED_PATH_DOWN = 'CONCATENATED_PATH_DOWN';
  public const DIAGNOSTIC_CONTROL_DETECTION_TIME_EXPIRED = 'CONTROL_DETECTION_TIME_EXPIRED';
  public const DIAGNOSTIC_DIAGNOSTIC_UNSPECIFIED = 'DIAGNOSTIC_UNSPECIFIED';
  public const DIAGNOSTIC_ECHO_FUNCTION_FAILED = 'ECHO_FUNCTION_FAILED';
  public const DIAGNOSTIC_FORWARDING_PLANE_RESET = 'FORWARDING_PLANE_RESET';
  public const DIAGNOSTIC_NEIGHBOR_SIGNALED_SESSION_DOWN = 'NEIGHBOR_SIGNALED_SESSION_DOWN';
  public const DIAGNOSTIC_NO_DIAGNOSTIC = 'NO_DIAGNOSTIC';
  public const DIAGNOSTIC_PATH_DOWN = 'PATH_DOWN';
  public const DIAGNOSTIC_REVERSE_CONCATENATED_PATH_DOWN = 'REVERSE_CONCATENATED_PATH_DOWN';
  public const STATE_ADMIN_DOWN = 'ADMIN_DOWN';
  public const STATE_DOWN = 'DOWN';
  public const STATE_INIT = 'INIT';
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  public const STATE_UP = 'UP';
  
  public $authenticationPresent;
  
  public $controlPlaneIndependent;
  
  public $demand;
  
  public $diagnostic;
  
  public $final;
  
  public $length;
  
  public $minEchoRxIntervalMs;
  
  public $minRxIntervalMs;
  
  public $minTxIntervalMs;
  
  public $multiplier;
  
  public $multipoint;
  
  public $myDiscriminator;
  
  public $poll;
  
  public $state;
  
  public $version;
  
  public $yourDiscriminator;

  
  public function setAuthenticationPresent($authenticationPresent)
  {
    $this->authenticationPresent = $authenticationPresent;
  }
  
  public function getAuthenticationPresent()
  {
    return $this->authenticationPresent;
  }
  
  public function setControlPlaneIndependent($controlPlaneIndependent)
  {
    $this->controlPlaneIndependent = $controlPlaneIndependent;
  }
  
  public function getControlPlaneIndependent()
  {
    return $this->controlPlaneIndependent;
  }
  
  public function setDemand($demand)
  {
    $this->demand = $demand;
  }
  
  public function getDemand()
  {
    return $this->demand;
  }
  
  public function setDiagnostic($diagnostic)
  {
    $this->diagnostic = $diagnostic;
  }
  
  public function getDiagnostic()
  {
    return $this->diagnostic;
  }
  
  public function setFinal($final)
  {
    $this->final = $final;
  }
  
  public function getFinal()
  {
    return $this->final;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setMinEchoRxIntervalMs($minEchoRxIntervalMs)
  {
    $this->minEchoRxIntervalMs = $minEchoRxIntervalMs;
  }
  
  public function getMinEchoRxIntervalMs()
  {
    return $this->minEchoRxIntervalMs;
  }
  
  public function setMinRxIntervalMs($minRxIntervalMs)
  {
    $this->minRxIntervalMs = $minRxIntervalMs;
  }
  
  public function getMinRxIntervalMs()
  {
    return $this->minRxIntervalMs;
  }
  
  public function setMinTxIntervalMs($minTxIntervalMs)
  {
    $this->minTxIntervalMs = $minTxIntervalMs;
  }
  
  public function getMinTxIntervalMs()
  {
    return $this->minTxIntervalMs;
  }
  
  public function setMultiplier($multiplier)
  {
    $this->multiplier = $multiplier;
  }
  
  public function getMultiplier()
  {
    return $this->multiplier;
  }
  
  public function setMultipoint($multipoint)
  {
    $this->multipoint = $multipoint;
  }
  
  public function getMultipoint()
  {
    return $this->multipoint;
  }
  
  public function setMyDiscriminator($myDiscriminator)
  {
    $this->myDiscriminator = $myDiscriminator;
  }
  
  public function getMyDiscriminator()
  {
    return $this->myDiscriminator;
  }
  
  public function setPoll($poll)
  {
    $this->poll = $poll;
  }
  
  public function getPoll()
  {
    return $this->poll;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setYourDiscriminator($yourDiscriminator)
  {
    $this->yourDiscriminator = $yourDiscriminator;
  }
  
  public function getYourDiscriminator()
  {
    return $this->yourDiscriminator;
  }
}


class_alias(BfdPacket::class, 'Google_Service_Compute_BfdPacket');
