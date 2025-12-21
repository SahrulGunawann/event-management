<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueDemogGenderCriteria extends \Google\Collection
{
  protected $collection_key = 'demogGenderCriteriaIds';
  public $demogGenderCriteriaIds;

  public function setDemogGenderCriteriaIds($demogGenderCriteriaIds)
  {
    $this->demogGenderCriteriaIds = $demogGenderCriteriaIds;
  }
  public function getDemogGenderCriteriaIds()
  {
    return $this->demogGenderCriteriaIds;
  }
}


class_alias(TargetingValueDemogGenderCriteria::class, 'Google_Service_AdExchangeBuyer_TargetingValueDemogGenderCriteria');
