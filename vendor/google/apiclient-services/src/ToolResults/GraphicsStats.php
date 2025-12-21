<?php


namespace Google\Service\ToolResults;

class GraphicsStats extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = GraphicsStatsBucket::class;
  protected $bucketsDataType = 'array';
  
  public $highInputLatencyCount;
  
  public $jankyFrames;
  
  public $missedVsyncCount;
  
  public $p50Millis;
  
  public $p90Millis;
  
  public $p95Millis;
  
  public $p99Millis;
  
  public $slowBitmapUploadCount;
  
  public $slowDrawCount;
  
  public $slowUiThreadCount;
  
  public $totalFrames;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
  
  public function setHighInputLatencyCount($highInputLatencyCount)
  {
    $this->highInputLatencyCount = $highInputLatencyCount;
  }
  
  public function getHighInputLatencyCount()
  {
    return $this->highInputLatencyCount;
  }
  
  public function setJankyFrames($jankyFrames)
  {
    $this->jankyFrames = $jankyFrames;
  }
  
  public function getJankyFrames()
  {
    return $this->jankyFrames;
  }
  
  public function setMissedVsyncCount($missedVsyncCount)
  {
    $this->missedVsyncCount = $missedVsyncCount;
  }
  
  public function getMissedVsyncCount()
  {
    return $this->missedVsyncCount;
  }
  
  public function setP50Millis($p50Millis)
  {
    $this->p50Millis = $p50Millis;
  }
  
  public function getP50Millis()
  {
    return $this->p50Millis;
  }
  
  public function setP90Millis($p90Millis)
  {
    $this->p90Millis = $p90Millis;
  }
  
  public function getP90Millis()
  {
    return $this->p90Millis;
  }
  
  public function setP95Millis($p95Millis)
  {
    $this->p95Millis = $p95Millis;
  }
  
  public function getP95Millis()
  {
    return $this->p95Millis;
  }
  
  public function setP99Millis($p99Millis)
  {
    $this->p99Millis = $p99Millis;
  }
  
  public function getP99Millis()
  {
    return $this->p99Millis;
  }
  
  public function setSlowBitmapUploadCount($slowBitmapUploadCount)
  {
    $this->slowBitmapUploadCount = $slowBitmapUploadCount;
  }
  
  public function getSlowBitmapUploadCount()
  {
    return $this->slowBitmapUploadCount;
  }
  
  public function setSlowDrawCount($slowDrawCount)
  {
    $this->slowDrawCount = $slowDrawCount;
  }
  
  public function getSlowDrawCount()
  {
    return $this->slowDrawCount;
  }
  
  public function setSlowUiThreadCount($slowUiThreadCount)
  {
    $this->slowUiThreadCount = $slowUiThreadCount;
  }
  
  public function getSlowUiThreadCount()
  {
    return $this->slowUiThreadCount;
  }
  
  public function setTotalFrames($totalFrames)
  {
    $this->totalFrames = $totalFrames;
  }
  
  public function getTotalFrames()
  {
    return $this->totalFrames;
  }
}


class_alias(GraphicsStats::class, 'Google_Service_ToolResults_GraphicsStats');
