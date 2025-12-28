<?php


namespace Google\Service\ToolResults;

class UnusedRoboDirective extends \Google\Model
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


class_alias(UnusedRoboDirective::class, 'Google_Service_ToolResults_UnusedRoboDirective');
