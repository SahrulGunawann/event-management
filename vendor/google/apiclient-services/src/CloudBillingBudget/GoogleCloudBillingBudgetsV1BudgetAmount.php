<?php


namespace Google\Service\CloudBillingBudget;

class GoogleCloudBillingBudgetsV1BudgetAmount extends \Google\Model
{
  protected $lastPeriodAmountType = GoogleCloudBillingBudgetsV1LastPeriodAmount::class;
  protected $lastPeriodAmountDataType = '';
  protected $specifiedAmountType = GoogleTypeMoney::class;
  protected $specifiedAmountDataType = '';

  
  public function setLastPeriodAmount(GoogleCloudBillingBudgetsV1LastPeriodAmount $lastPeriodAmount)
  {
    $this->lastPeriodAmount = $lastPeriodAmount;
  }
  
  public function getLastPeriodAmount()
  {
    return $this->lastPeriodAmount;
  }
  
  public function setSpecifiedAmount(GoogleTypeMoney $specifiedAmount)
  {
    $this->specifiedAmount = $specifiedAmount;
  }
  
  public function getSpecifiedAmount()
  {
    return $this->specifiedAmount;
  }
}


class_alias(GoogleCloudBillingBudgetsV1BudgetAmount::class, 'Google_Service_CloudBillingBudget_GoogleCloudBillingBudgetsV1BudgetAmount');
