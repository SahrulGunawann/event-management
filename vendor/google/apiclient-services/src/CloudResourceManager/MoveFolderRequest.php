<?php


namespace Google\Service\CloudResourceManager;

class MoveFolderRequest extends \Google\Model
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


class_alias(MoveFolderRequest::class, 'Google_Service_CloudResourceManager_MoveFolderRequest');
