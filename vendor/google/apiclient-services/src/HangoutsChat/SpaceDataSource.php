<?php


namespace Google\Service\HangoutsChat;

class SpaceDataSource extends \Google\Model
{
  
  public $defaultToCurrentSpace;

  
  public function setDefaultToCurrentSpace($defaultToCurrentSpace)
  {
    $this->defaultToCurrentSpace = $defaultToCurrentSpace;
  }
  
  public function getDefaultToCurrentSpace()
  {
    return $this->defaultToCurrentSpace;
  }
}


class_alias(SpaceDataSource::class, 'Google_Service_HangoutsChat_SpaceDataSource');
