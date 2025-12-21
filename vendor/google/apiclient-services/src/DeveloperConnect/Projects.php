<?php


namespace Google\Service\DeveloperConnect;

class Projects extends \Google\Collection
{
  protected $collection_key = 'projectIds';
  
  public $projectIds;

  
  public function setProjectIds($projectIds)
  {
    $this->projectIds = $projectIds;
  }
  
  public function getProjectIds()
  {
    return $this->projectIds;
  }
}


class_alias(Projects::class, 'Google_Service_DeveloperConnect_Projects');
