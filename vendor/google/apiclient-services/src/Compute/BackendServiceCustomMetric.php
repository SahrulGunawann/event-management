<?php


namespace Google\Service\Compute;

class BackendServiceCustomMetric extends \Google\Model
{
  
  public $dryRun;
  
  public $name;

  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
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


class_alias(BackendServiceCustomMetric::class, 'Google_Service_Compute_BackendServiceCustomMetric');
