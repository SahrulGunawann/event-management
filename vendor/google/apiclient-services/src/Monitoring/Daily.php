<?php


namespace Google\Service\Monitoring;

class Daily extends \Google\Model
{
  protected $executionTimeType = TimeOfDay::class;
  protected $executionTimeDataType = '';
  
  public $periodicity;

  
  public function setExecutionTime(TimeOfDay $executionTime)
  {
    $this->executionTime = $executionTime;
  }
  
  public function getExecutionTime()
  {
    return $this->executionTime;
  }
  
  public function setPeriodicity($periodicity)
  {
    $this->periodicity = $periodicity;
  }
  
  public function getPeriodicity()
  {
    return $this->periodicity;
  }
}


class_alias(Daily::class, 'Google_Service_Monitoring_Daily');
