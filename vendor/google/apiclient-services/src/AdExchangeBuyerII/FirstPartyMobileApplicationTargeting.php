<?php


namespace Google\Service\AdExchangeBuyerII;

class FirstPartyMobileApplicationTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedAppIds';
  
  public $excludedAppIds;
  
  public $targetedAppIds;

  
  public function setExcludedAppIds($excludedAppIds)
  {
    $this->excludedAppIds = $excludedAppIds;
  }
  
  public function getExcludedAppIds()
  {
    return $this->excludedAppIds;
  }
  
  public function setTargetedAppIds($targetedAppIds)
  {
    $this->targetedAppIds = $targetedAppIds;
  }
  
  public function getTargetedAppIds()
  {
    return $this->targetedAppIds;
  }
}


class_alias(FirstPartyMobileApplicationTargeting::class, 'Google_Service_AdExchangeBuyerII_FirstPartyMobileApplicationTargeting');
