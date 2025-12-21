<?php


namespace Google\Service\Backupdr;

class ComputeInstanceTargetEnvironment extends \Google\Model
{
  
  public $project;
  
  public $zone;

  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ComputeInstanceTargetEnvironment::class, 'Google_Service_Backupdr_ComputeInstanceTargetEnvironment');
