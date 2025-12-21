<?php


namespace Google\Service\HangoutsChat;

class Media extends \Google\Model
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


class_alias(Media::class, 'Google_Service_HangoutsChat_Media');
