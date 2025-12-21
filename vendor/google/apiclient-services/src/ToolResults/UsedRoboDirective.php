<?php


namespace Google\Service\ToolResults;

class UsedRoboDirective extends \Google\Model
{
  
  public $resourceName;

  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(UsedRoboDirective::class, 'Google_Service_ToolResults_UsedRoboDirective');
