<?php


namespace Google\Service\MigrationCenterAPI;

class FitDescriptor extends \Google\Model
{
  
  public const FIT_LEVEL_FIT_LEVEL_UNSPECIFIED = 'FIT_LEVEL_UNSPECIFIED';
  
  public const FIT_LEVEL_FIT = 'FIT';
  
  public const FIT_LEVEL_NO_FIT = 'NO_FIT';
  
  public const FIT_LEVEL_REQUIRES_EFFORT = 'REQUIRES_EFFORT';
  
  public $fitLevel;

  
  public function setFitLevel($fitLevel)
  {
    $this->fitLevel = $fitLevel;
  }
  
  public function getFitLevel()
  {
    return $this->fitLevel;
  }
}


class_alias(FitDescriptor::class, 'Google_Service_MigrationCenterAPI_FitDescriptor');
