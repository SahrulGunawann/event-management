<?php


namespace Google\Service\CloudLifeSciences;

class DelayedEvent extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $cause;
  
  public $metrics;

  
  public function setCause($cause)
  {
    $this->cause = $cause;
  }
  
  public function getCause()
  {
    return $this->cause;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
}


class_alias(DelayedEvent::class, 'Google_Service_CloudLifeSciences_DelayedEvent');
