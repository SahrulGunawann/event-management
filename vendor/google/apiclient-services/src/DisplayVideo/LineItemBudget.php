<?php


namespace Google\Service\DisplayVideo;

class LineItemBudget extends \Google\Model
{
  
  public const BUDGET_ALLOCATION_TYPE_LINE_ITEM_BUDGET_ALLOCATION_TYPE_UNSPECIFIED = 'LINE_ITEM_BUDGET_ALLOCATION_TYPE_UNSPECIFIED';
  
  public const BUDGET_ALLOCATION_TYPE_LINE_ITEM_BUDGET_ALLOCATION_TYPE_AUTOMATIC = 'LINE_ITEM_BUDGET_ALLOCATION_TYPE_AUTOMATIC';
  
  public const BUDGET_ALLOCATION_TYPE_LINE_ITEM_BUDGET_ALLOCATION_TYPE_FIXED = 'LINE_ITEM_BUDGET_ALLOCATION_TYPE_FIXED';
  
  public const BUDGET_ALLOCATION_TYPE_LINE_ITEM_BUDGET_ALLOCATION_TYPE_UNLIMITED = 'LINE_ITEM_BUDGET_ALLOCATION_TYPE_UNLIMITED';
  
  public const BUDGET_UNIT_BUDGET_UNIT_UNSPECIFIED = 'BUDGET_UNIT_UNSPECIFIED';
  
  public const BUDGET_UNIT_BUDGET_UNIT_CURRENCY = 'BUDGET_UNIT_CURRENCY';
  
  public const BUDGET_UNIT_BUDGET_UNIT_IMPRESSIONS = 'BUDGET_UNIT_IMPRESSIONS';
  
  public $budgetAllocationType;
  
  public $budgetUnit;
  
  public $maxAmount;

  
  public function setBudgetAllocationType($budgetAllocationType)
  {
    $this->budgetAllocationType = $budgetAllocationType;
  }
  
  public function getBudgetAllocationType()
  {
    return $this->budgetAllocationType;
  }
  
  public function setBudgetUnit($budgetUnit)
  {
    $this->budgetUnit = $budgetUnit;
  }
  
  public function getBudgetUnit()
  {
    return $this->budgetUnit;
  }
  
  public function setMaxAmount($maxAmount)
  {
    $this->maxAmount = $maxAmount;
  }
  
  public function getMaxAmount()
  {
    return $this->maxAmount;
  }
}


class_alias(LineItemBudget::class, 'Google_Service_DisplayVideo_LineItemBudget');
