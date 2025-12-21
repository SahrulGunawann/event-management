<?php


namespace Google\Service\YouTube;

class LevelDetails extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(LevelDetails::class, 'Google_Service_YouTube_LevelDetails');
