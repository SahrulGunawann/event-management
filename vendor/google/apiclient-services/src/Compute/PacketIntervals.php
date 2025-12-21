<?php


namespace Google\Service\Compute;

class PacketIntervals extends \Google\Model
{
  public const DURATION_DURATION_UNSPECIFIED = 'DURATION_UNSPECIFIED';
  public const DURATION_HOUR = 'HOUR';
  
  public const DURATION_MAX = 'MAX';
  public const DURATION_MINUTE = 'MINUTE';
  
  public const TYPE_LOOPBACK = 'LOOPBACK';
  
  public const TYPE_RECEIVE = 'RECEIVE';
  
  public const TYPE_TRANSMIT = 'TRANSMIT';
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public $avgMs;
  
  public $duration;
  
  public $maxMs;
  
  public $minMs;
  
  public $numIntervals;
  
  public $type;

  
  public function setAvgMs($avgMs)
  {
    $this->avgMs = $avgMs;
  }
  
  public function getAvgMs()
  {
    return $this->avgMs;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setMaxMs($maxMs)
  {
    $this->maxMs = $maxMs;
  }
  
  public function getMaxMs()
  {
    return $this->maxMs;
  }
  
  public function setMinMs($minMs)
  {
    $this->minMs = $minMs;
  }
  
  public function getMinMs()
  {
    return $this->minMs;
  }
  
  public function setNumIntervals($numIntervals)
  {
    $this->numIntervals = $numIntervals;
  }
  
  public function getNumIntervals()
  {
    return $this->numIntervals;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PacketIntervals::class, 'Google_Service_Compute_PacketIntervals');
