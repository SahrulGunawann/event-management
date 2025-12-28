<?php


namespace Google\Service\FirebaseAppHosting;

class RunConfig extends \Google\Model
{
  
  public $concurrency;
  
  public $cpu;
  
  public $maxInstances;
  
  public $memoryMib;
  
  public $minInstances;

  
  public function setConcurrency($concurrency)
  {
    $this->concurrency = $concurrency;
  }
  
  public function getConcurrency()
  {
    return $this->concurrency;
  }
  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMaxInstances($maxInstances)
  {
    $this->maxInstances = $maxInstances;
  }
  
  public function getMaxInstances()
  {
    return $this->maxInstances;
  }
  
  public function setMemoryMib($memoryMib)
  {
    $this->memoryMib = $memoryMib;
  }
  
  public function getMemoryMib()
  {
    return $this->memoryMib;
  }
  
  public function setMinInstances($minInstances)
  {
    $this->minInstances = $minInstances;
  }
  
  public function getMinInstances()
  {
    return $this->minInstances;
  }
}


class_alias(RunConfig::class, 'Google_Service_FirebaseAppHosting_RunConfig');
