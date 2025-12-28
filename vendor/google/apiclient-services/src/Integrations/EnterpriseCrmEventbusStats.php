<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusStats extends \Google\Model
{
  protected $dimensionsType = EnterpriseCrmEventbusStatsDimensions::class;
  protected $dimensionsDataType = '';
  
  public $durationInSeconds;
  
  public $errorRate;
  
  public $qps;
  
  public $warningRate;

  
  public function setDimensions(EnterpriseCrmEventbusStatsDimensions $dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  public function setDurationInSeconds($durationInSeconds)
  {
    $this->durationInSeconds = $durationInSeconds;
  }
  public function getDurationInSeconds()
  {
    return $this->durationInSeconds;
  }
  public function setErrorRate($errorRate)
  {
    $this->errorRate = $errorRate;
  }
  public function getErrorRate()
  {
    return $this->errorRate;
  }
  public function setQps($qps)
  {
    $this->qps = $qps;
  }
  public function getQps()
  {
    return $this->qps;
  }
  public function setWarningRate($warningRate)
  {
    $this->warningRate = $warningRate;
  }
  public function getWarningRate()
  {
    return $this->warningRate;
  }
}


class_alias(EnterpriseCrmEventbusStats::class, 'Google_Service_Integrations_EnterpriseCrmEventbusStats');
