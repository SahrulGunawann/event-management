<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedGroupVisibility extends \Google\Model
{
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AppsDynamiteSharedGroupVisibility::class, 'Google_Service_CloudSearch_AppsDynamiteSharedGroupVisibility');
