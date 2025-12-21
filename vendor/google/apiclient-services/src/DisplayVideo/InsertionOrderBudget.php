<?php


namespace Google\Service\DisplayVideo;

class InsertionOrderBudget extends \Google\Collection
{
  
  public const AUTOMATION_TYPE_INSERTION_ORDER_AUTOMATION_TYPE_UNSPECIFIED = 'INSERTION_ORDER_AUTOMATION_TYPE_UNSPECIFIED';
  
  public const AUTOMATION_TYPE_INSERTION_ORDER_AUTOMATION_TYPE_BUDGET = 'INSERTION_ORDER_AUTOMATION_TYPE_BUDGET';
  
  public const AUTOMATION_TYPE_INSERTION_ORDER_AUTOMATION_TYPE_NONE = 'INSERTION_ORDER_AUTOMATION_TYPE_NONE';
  
  public const AUTOMATION_TYPE_INSERTION_ORDER_AUTOMATION_TYPE_BID_BUDGET = 'INSERTION_ORDER_AUTOMATION_TYPE_BID_BUDGET';
  
  public const BUDGET_UNIT_BUDGET_UNIT_UNSPECIFIED = 'BUDGET_UNIT_UNSPECIFIED';
  
  public const BUDGET_UNIT_BUDGET_UNIT_CURRENCY = 'BUDGET_UNIT_CURRENCY';
  
  public const BUDGET_UNIT_BUDGET_UNIT_IMPRESSIONS = 'BUDGET_UNIT_IMPRESSIONS';
  protected $collection_key = 'budgetSegments';
  
  public $automationType;
  protected $budgetSegmentsType = InsertionOrderBudgetSegment::class;
  protected $budgetSegmentsDataType = 'array';
  
  public $budgetUnit;

  
  public function setAutomationType($automationType)
  {
    $this->automationType = $automationType;
  }
  
  public function getAutomationType()
  {
    return $this->automationType;
  }
  
  public function setBudgetSegments($budgetSegments)
  {
    $this->budgetSegments = $budgetSegments;
  }
  
  public function getBudgetSegments()
  {
    return $this->budgetSegments;
  }
  
  public function setBudgetUnit($budgetUnit)
  {
    $this->budgetUnit = $budgetUnit;
  }
  
  public function getBudgetUnit()
  {
    return $this->budgetUnit;
  }
}


class_alias(InsertionOrderBudget::class, 'Google_Service_DisplayVideo_InsertionOrderBudget');
