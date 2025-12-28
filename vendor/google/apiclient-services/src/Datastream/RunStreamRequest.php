<?php


namespace Google\Service\Datastream;

class RunStreamRequest extends \Google\Model
{
  protected $cdcStrategyType = CdcStrategy::class;
  protected $cdcStrategyDataType = '';
  
  public $force;

  
  public function setCdcStrategy(CdcStrategy $cdcStrategy)
  {
    $this->cdcStrategy = $cdcStrategy;
  }
  
  public function getCdcStrategy()
  {
    return $this->cdcStrategy;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
}


class_alias(RunStreamRequest::class, 'Google_Service_Datastream_RunStreamRequest');
