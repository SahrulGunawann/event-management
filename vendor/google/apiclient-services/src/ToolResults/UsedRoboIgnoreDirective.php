<?php


namespace Google\Service\ToolResults;

class UsedRoboIgnoreDirective extends \Google\Model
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


class_alias(UsedRoboIgnoreDirective::class, 'Google_Service_ToolResults_UsedRoboIgnoreDirective');
