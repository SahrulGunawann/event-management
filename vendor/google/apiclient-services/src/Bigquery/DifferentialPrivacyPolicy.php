<?php


namespace Google\Service\Bigquery;

class DifferentialPrivacyPolicy extends \Google\Model
{
  
  public $deltaBudget;
  
  public $deltaBudgetRemaining;
  
  public $deltaPerQuery;
  
  public $epsilonBudget;
  
  public $epsilonBudgetRemaining;
  
  public $maxEpsilonPerQuery;
  
  public $maxGroupsContributed;
  
  public $privacyUnitColumn;

  public function setDeltaBudget($deltaBudget)
  {
    $this->deltaBudget = $deltaBudget;
  }
  public function getDeltaBudget()
  {
    return $this->deltaBudget;
  }
  public function setDeltaBudgetRemaining($deltaBudgetRemaining)
  {
    $this->deltaBudgetRemaining = $deltaBudgetRemaining;
  }
  public function getDeltaBudgetRemaining()
  {
    return $this->deltaBudgetRemaining;
  }
  public function setDeltaPerQuery($deltaPerQuery)
  {
    $this->deltaPerQuery = $deltaPerQuery;
  }
  public function getDeltaPerQuery()
  {
    return $this->deltaPerQuery;
  }
  public function setEpsilonBudget($epsilonBudget)
  {
    $this->epsilonBudget = $epsilonBudget;
  }
  public function getEpsilonBudget()
  {
    return $this->epsilonBudget;
  }
  public function setEpsilonBudgetRemaining($epsilonBudgetRemaining)
  {
    $this->epsilonBudgetRemaining = $epsilonBudgetRemaining;
  }
  public function getEpsilonBudgetRemaining()
  {
    return $this->epsilonBudgetRemaining;
  }
  public function setMaxEpsilonPerQuery($maxEpsilonPerQuery)
  {
    $this->maxEpsilonPerQuery = $maxEpsilonPerQuery;
  }
  public function getMaxEpsilonPerQuery()
  {
    return $this->maxEpsilonPerQuery;
  }
  
  public function setMaxGroupsContributed($maxGroupsContributed)
  {
    $this->maxGroupsContributed = $maxGroupsContributed;
  }
  
  public function getMaxGroupsContributed()
  {
    return $this->maxGroupsContributed;
  }
  
  public function setPrivacyUnitColumn($privacyUnitColumn)
  {
    $this->privacyUnitColumn = $privacyUnitColumn;
  }
  
  public function getPrivacyUnitColumn()
  {
    return $this->privacyUnitColumn;
  }
}


class_alias(DifferentialPrivacyPolicy::class, 'Google_Service_Bigquery_DifferentialPrivacyPolicy');
