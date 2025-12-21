<?php


namespace Google\Service\RealTimeBidding;

class NumericTargetingDimension extends \Google\Collection
{
  protected $collection_key = 'includedIds';
  
  public $excludedIds;
  
  public $includedIds;

  
  public function setExcludedIds($excludedIds)
  {
    $this->excludedIds = $excludedIds;
  }
  
  public function getExcludedIds()
  {
    return $this->excludedIds;
  }
  
  public function setIncludedIds($includedIds)
  {
    $this->includedIds = $includedIds;
  }
  
  public function getIncludedIds()
  {
    return $this->includedIds;
  }
}


class_alias(NumericTargetingDimension::class, 'Google_Service_RealTimeBidding_NumericTargetingDimension');
