<?php


namespace Google\Service\NetworkManagement;

class LatencyPercentile extends \Google\Model
{
  
  public $latencyMicros;
  
  public $percent;

  
  public function setLatencyMicros($latencyMicros)
  {
    $this->latencyMicros = $latencyMicros;
  }
  
  public function getLatencyMicros()
  {
    return $this->latencyMicros;
  }
  
  public function setPercent($percent)
  {
    $this->percent = $percent;
  }
  
  public function getPercent()
  {
    return $this->percent;
  }
}


class_alias(LatencyPercentile::class, 'Google_Service_NetworkManagement_LatencyPercentile');
