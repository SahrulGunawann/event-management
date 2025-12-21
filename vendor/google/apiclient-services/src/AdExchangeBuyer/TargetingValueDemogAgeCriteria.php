<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueDemogAgeCriteria extends \Google\Collection
{
  protected $collection_key = 'demogAgeCriteriaIds';
  public $demogAgeCriteriaIds;

  public function setDemogAgeCriteriaIds($demogAgeCriteriaIds)
  {
    $this->demogAgeCriteriaIds = $demogAgeCriteriaIds;
  }
  public function getDemogAgeCriteriaIds()
  {
    return $this->demogAgeCriteriaIds;
  }
}


class_alias(TargetingValueDemogAgeCriteria::class, 'Google_Service_AdExchangeBuyer_TargetingValueDemogAgeCriteria');
