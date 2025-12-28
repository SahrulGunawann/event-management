<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class CriteriaTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedCriteriaIds';
  
  public $excludedCriteriaIds;
  
  public $targetedCriteriaIds;

  
  public function setExcludedCriteriaIds($excludedCriteriaIds)
  {
    $this->excludedCriteriaIds = $excludedCriteriaIds;
  }
  
  public function getExcludedCriteriaIds()
  {
    return $this->excludedCriteriaIds;
  }
  
  public function setTargetedCriteriaIds($targetedCriteriaIds)
  {
    $this->targetedCriteriaIds = $targetedCriteriaIds;
  }
  
  public function getTargetedCriteriaIds()
  {
    return $this->targetedCriteriaIds;
  }
}


class_alias(CriteriaTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_CriteriaTargeting');
