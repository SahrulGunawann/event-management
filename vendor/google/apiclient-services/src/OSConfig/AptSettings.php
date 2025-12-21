<?php


namespace Google\Service\OSConfig;

class AptSettings extends \Google\Collection
{
  protected $collection_key = 'exclusivePackages';
  
  public $excludes;
  
  public $exclusivePackages;
  
  public $type;

  
  public function setExcludes($excludes)
  {
    $this->excludes = $excludes;
  }
  
  public function getExcludes()
  {
    return $this->excludes;
  }
  
  public function setExclusivePackages($exclusivePackages)
  {
    $this->exclusivePackages = $exclusivePackages;
  }
  
  public function getExclusivePackages()
  {
    return $this->exclusivePackages;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AptSettings::class, 'Google_Service_OSConfig_AptSettings');
