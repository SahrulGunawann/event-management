<?php


namespace Google\Service\OSConfig;

class WindowsUpdateSettings extends \Google\Collection
{
  protected $collection_key = 'exclusivePatches';
  
  public $classifications;
  
  public $excludes;
  
  public $exclusivePatches;

  
  public function setClassifications($classifications)
  {
    $this->classifications = $classifications;
  }
  
  public function getClassifications()
  {
    return $this->classifications;
  }
  
  public function setExcludes($excludes)
  {
    $this->excludes = $excludes;
  }
  
  public function getExcludes()
  {
    return $this->excludes;
  }
  
  public function setExclusivePatches($exclusivePatches)
  {
    $this->exclusivePatches = $exclusivePatches;
  }
  
  public function getExclusivePatches()
  {
    return $this->exclusivePatches;
  }
}


class_alias(WindowsUpdateSettings::class, 'Google_Service_OSConfig_WindowsUpdateSettings');
