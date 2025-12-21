<?php


namespace Google\Service\AlertCenter;

class UserDefinedDetectorInfo extends \Google\Model
{
  
  public $displayName;
  
  public $resourceName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(UserDefinedDetectorInfo::class, 'Google_Service_AlertCenter_UserDefinedDetectorInfo');
