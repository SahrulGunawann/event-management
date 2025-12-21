<?php


namespace Google\Service\Compute;

class BfdStatus extends \Google\Collection
{
  public const BFD_SESSION_INITIALIZATION_MODE_ACTIVE = 'ACTIVE';
  public const BFD_SESSION_INITIALIZATION_MODE_DISABLED = 'DISABLED';
  public const BFD_SESSION_INITIALIZATION_MODE_PASSIVE = 'PASSIVE';
  public const LOCAL_DIAGNOSTIC_ADMINISTRATIVELY_DOWN = 'ADMINISTRATIVELY_DOWN';
  public const LOCAL_DIAGNOSTIC_CONCATENATED_PATH_DOWN = 'CONCATENATED_PATH_DOWN';
  public const LOCAL_DIAGNOSTIC_CONTROL_DETECTION_TIME_EXPIRED = 'CONTROL_DETECTION_TIME_EXPIRED';
  public const LOCAL_DIAGNOSTIC_DIAGNOSTIC_UNSPECIFIED = 'DIAGNOSTIC_UNSPECIFIED';
  public const LOCAL_DIAGNOSTIC_ECHO_FUNCTION_FAILED = 'ECHO_FUNCTION_FAILED';
  public const LOCAL_DIAGNOSTIC_FORWARDING_PLANE_RESET = 'FORWARDING_PLANE_RESET';
  public const LOCAL_DIAGNOSTIC_NEIGHBOR_SIGNALED_SESSION_DOWN = 'NEIGHBOR_SIGNALED_SESSION_DOWN';
  public const LOCAL_DIAGNOSTIC_NO_DIAGNOSTIC = 'NO_DIAGNOSTIC';
  public const LOCAL_DIAGNOSTIC_PATH_DOWN = 'PATH_DOWN';
  public const LOCAL_DIAGNOSTIC_REVERSE_CONCATENATED_PATH_DOWN = 'REVERSE_CONCATENATED_PATH_DOWN';
  public const LOCAL_STATE_ADMIN_DOWN = 'ADMIN_DOWN';
  public const LOCAL_STATE_DOWN = 'DOWN';
  public const LOCAL_STATE_INIT = 'INIT';
  public const LOCAL_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  public const LOCAL_STATE_UP = 'UP';
  protected $collection_key = 'controlPacketIntervals';
  
  public $bfdSessionInitializationMode;
  
  public $configUpdateTimestampMicros;
  protected $controlPacketCountsType = BfdStatusPacketCounts::class;
  protected $controlPacketCountsDataType = '';
  protected $controlPacketIntervalsType = PacketIntervals::class;
  protected $controlPacketIntervalsDataType = 'array';
  
  public $localDiagnostic;
  
  public $localState;
  
  public $negotiatedLocalControlTxIntervalMs;
  protected $rxPacketType = BfdPacket::class;
  protected $rxPacketDataType = '';
  protected $txPacketType = BfdPacket::class;
  protected $txPacketDataType = '';
  
  public $uptimeMs;

  
  public function setBfdSessionInitializationMode($bfdSessionInitializationMode)
  {
    $this->bfdSessionInitializationMode = $bfdSessionInitializationMode;
  }
  
  public function getBfdSessionInitializationMode()
  {
    return $this->bfdSessionInitializationMode;
  }
  
  public function setConfigUpdateTimestampMicros($configUpdateTimestampMicros)
  {
    $this->configUpdateTimestampMicros = $configUpdateTimestampMicros;
  }
  
  public function getConfigUpdateTimestampMicros()
  {
    return $this->configUpdateTimestampMicros;
  }
  
  public function setControlPacketCounts(BfdStatusPacketCounts $controlPacketCounts)
  {
    $this->controlPacketCounts = $controlPacketCounts;
  }
  
  public function getControlPacketCounts()
  {
    return $this->controlPacketCounts;
  }
  
  public function setControlPacketIntervals($controlPacketIntervals)
  {
    $this->controlPacketIntervals = $controlPacketIntervals;
  }
  
  public function getControlPacketIntervals()
  {
    return $this->controlPacketIntervals;
  }
  
  public function setLocalDiagnostic($localDiagnostic)
  {
    $this->localDiagnostic = $localDiagnostic;
  }
  
  public function getLocalDiagnostic()
  {
    return $this->localDiagnostic;
  }
  
  public function setLocalState($localState)
  {
    $this->localState = $localState;
  }
  
  public function getLocalState()
  {
    return $this->localState;
  }
  
  public function setNegotiatedLocalControlTxIntervalMs($negotiatedLocalControlTxIntervalMs)
  {
    $this->negotiatedLocalControlTxIntervalMs = $negotiatedLocalControlTxIntervalMs;
  }
  
  public function getNegotiatedLocalControlTxIntervalMs()
  {
    return $this->negotiatedLocalControlTxIntervalMs;
  }
  
  public function setRxPacket(BfdPacket $rxPacket)
  {
    $this->rxPacket = $rxPacket;
  }
  
  public function getRxPacket()
  {
    return $this->rxPacket;
  }
  
  public function setTxPacket(BfdPacket $txPacket)
  {
    $this->txPacket = $txPacket;
  }
  
  public function getTxPacket()
  {
    return $this->txPacket;
  }
  
  public function setUptimeMs($uptimeMs)
  {
    $this->uptimeMs = $uptimeMs;
  }
  
  public function getUptimeMs()
  {
    return $this->uptimeMs;
  }
}


class_alias(BfdStatus::class, 'Google_Service_Compute_BfdStatus');
