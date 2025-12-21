<?php


namespace Google\Service\CloudSearch;

class VPCSettings extends \Google\Model
{
  
  public $project;

  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(VPCSettings::class, 'Google_Service_CloudSearch_VPCSettings');
