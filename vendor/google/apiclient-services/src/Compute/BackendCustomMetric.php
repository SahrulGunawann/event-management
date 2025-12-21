<?php


namespace Google\Service\Compute;

class BackendCustomMetric extends \Google\Model
{
  
  public $dryRun;
  
  public $maxUtilization;
  
  public $name;

  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setMaxUtilization($maxUtilization)
  {
    $this->maxUtilization = $maxUtilization;
  }
  
  public function getMaxUtilization()
  {
    return $this->maxUtilization;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BackendCustomMetric::class, 'Google_Service_Compute_BackendCustomMetric');
