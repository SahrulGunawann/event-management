<?php


namespace Google\Service\WorkloadManager;

class RequirementOverride extends \Google\Model
{
  
  public $ziOverride;
  
  public $zsOverride;

  
  public function setZiOverride($ziOverride)
  {
    $this->ziOverride = $ziOverride;
  }
  
  public function getZiOverride()
  {
    return $this->ziOverride;
  }
  
  public function setZsOverride($zsOverride)
  {
    $this->zsOverride = $zsOverride;
  }
  
  public function getZsOverride()
  {
    return $this->zsOverride;
  }
}


class_alias(RequirementOverride::class, 'Google_Service_WorkloadManager_RequirementOverride');
