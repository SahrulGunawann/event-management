<?php


namespace Google\Service\AnalyticsReporting;

class CohortGroup extends \Google\Collection
{
  protected $collection_key = 'cohorts';
  protected $cohortsType = Cohort::class;
  protected $cohortsDataType = 'array';
  
  public $lifetimeValue;

  
  public function setCohorts($cohorts)
  {
    $this->cohorts = $cohorts;
  }
  
  public function getCohorts()
  {
    return $this->cohorts;
  }
  
  public function setLifetimeValue($lifetimeValue)
  {
    $this->lifetimeValue = $lifetimeValue;
  }
  
  public function getLifetimeValue()
  {
    return $this->lifetimeValue;
  }
}


class_alias(CohortGroup::class, 'Google_Service_AnalyticsReporting_CohortGroup');
