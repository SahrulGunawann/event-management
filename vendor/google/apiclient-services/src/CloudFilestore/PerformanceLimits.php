<?php


namespace Google\Service\CloudFilestore;

class PerformanceLimits extends \Google\Model
{
  
  public $maxIops;
  
  public $maxReadIops;
  
  public $maxReadThroughputBps;
  
  public $maxWriteIops;
  
  public $maxWriteThroughputBps;

  
  public function setMaxIops($maxIops)
  {
    $this->maxIops = $maxIops;
  }
  
  public function getMaxIops()
  {
    return $this->maxIops;
  }
  
  public function setMaxReadIops($maxReadIops)
  {
    $this->maxReadIops = $maxReadIops;
  }
  
  public function getMaxReadIops()
  {
    return $this->maxReadIops;
  }
  
  public function setMaxReadThroughputBps($maxReadThroughputBps)
  {
    $this->maxReadThroughputBps = $maxReadThroughputBps;
  }
  
  public function getMaxReadThroughputBps()
  {
    return $this->maxReadThroughputBps;
  }
  
  public function setMaxWriteIops($maxWriteIops)
  {
    $this->maxWriteIops = $maxWriteIops;
  }
  
  public function getMaxWriteIops()
  {
    return $this->maxWriteIops;
  }
  
  public function setMaxWriteThroughputBps($maxWriteThroughputBps)
  {
    $this->maxWriteThroughputBps = $maxWriteThroughputBps;
  }
  
  public function getMaxWriteThroughputBps()
  {
    return $this->maxWriteThroughputBps;
  }
}


class_alias(PerformanceLimits::class, 'Google_Service_CloudFilestore_PerformanceLimits');
