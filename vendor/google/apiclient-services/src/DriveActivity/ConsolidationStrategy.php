<?php


namespace Google\Service\DriveActivity;

class ConsolidationStrategy extends \Google\Model
{
  protected $legacyType = Legacy::class;
  protected $legacyDataType = '';
  protected $noneType = NoConsolidation::class;
  protected $noneDataType = '';

  
  public function setLegacy(Legacy $legacy)
  {
    $this->legacy = $legacy;
  }
  
  public function getLegacy()
  {
    return $this->legacy;
  }
  
  public function setNone(NoConsolidation $none)
  {
    $this->none = $none;
  }
  
  public function getNone()
  {
    return $this->none;
  }
}


class_alias(ConsolidationStrategy::class, 'Google_Service_DriveActivity_ConsolidationStrategy');
