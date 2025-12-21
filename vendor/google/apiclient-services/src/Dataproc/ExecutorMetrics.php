<?php


namespace Google\Service\Dataproc;

class ExecutorMetrics extends \Google\Model
{
  
  public $metrics;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
}


class_alias(ExecutorMetrics::class, 'Google_Service_Dataproc_ExecutorMetrics');
