<?php


namespace Google\Service\CloudResourceManager;

class MoveProjectRequest extends \Google\Model
{
  
  public $destinationParent;

  
  public function setDestinationParent($destinationParent)
  {
    $this->destinationParent = $destinationParent;
  }
  
  public function getDestinationParent()
  {
    return $this->destinationParent;
  }
}


class_alias(MoveProjectRequest::class, 'Google_Service_CloudResourceManager_MoveProjectRequest');
