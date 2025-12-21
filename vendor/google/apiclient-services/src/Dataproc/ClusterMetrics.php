<?php


namespace Google\Service\Dataproc;

class ClusterMetrics extends \Google\Model
{
  
  public $hdfsMetrics;
  
  public $yarnMetrics;

  
  public function setHdfsMetrics($hdfsMetrics)
  {
    $this->hdfsMetrics = $hdfsMetrics;
  }
  
  public function getHdfsMetrics()
  {
    return $this->hdfsMetrics;
  }
  
  public function setYarnMetrics($yarnMetrics)
  {
    $this->yarnMetrics = $yarnMetrics;
  }
  
  public function getYarnMetrics()
  {
    return $this->yarnMetrics;
  }
}


class_alias(ClusterMetrics::class, 'Google_Service_Dataproc_ClusterMetrics');
