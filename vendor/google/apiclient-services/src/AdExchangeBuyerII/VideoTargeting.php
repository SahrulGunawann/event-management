<?php


namespace Google\Service\AdExchangeBuyerII;

class VideoTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedPositionTypes';
  
  public $excludedPositionTypes;
  
  public $targetedPositionTypes;

  
  public function setExcludedPositionTypes($excludedPositionTypes)
  {
    $this->excludedPositionTypes = $excludedPositionTypes;
  }
  
  public function getExcludedPositionTypes()
  {
    return $this->excludedPositionTypes;
  }
  
  public function setTargetedPositionTypes($targetedPositionTypes)
  {
    $this->targetedPositionTypes = $targetedPositionTypes;
  }
  
  public function getTargetedPositionTypes()
  {
    return $this->targetedPositionTypes;
  }
}


class_alias(VideoTargeting::class, 'Google_Service_AdExchangeBuyerII_VideoTargeting');
