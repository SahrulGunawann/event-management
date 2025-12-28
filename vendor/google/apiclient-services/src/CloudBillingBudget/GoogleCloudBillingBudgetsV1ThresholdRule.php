<?php


namespace Google\Service\CloudBillingBudget;

class GoogleCloudBillingBudgetsV1ThresholdRule extends \Google\Model
{
  
  public const SPEND_BASIS_BASIS_UNSPECIFIED = 'BASIS_UNSPECIFIED';
  
  public const SPEND_BASIS_CURRENT_SPEND = 'CURRENT_SPEND';
  
  public const SPEND_BASIS_FORECASTED_SPEND = 'FORECASTED_SPEND';
  
  public $spendBasis;
  
  public $thresholdPercent;

  
  public function setSpendBasis($spendBasis)
  {
    $this->spendBasis = $spendBasis;
  }
  
  public function getSpendBasis()
  {
    return $this->spendBasis;
  }
  public function setThresholdPercent($thresholdPercent)
  {
    $this->thresholdPercent = $thresholdPercent;
  }
  public function getThresholdPercent()
  {
    return $this->thresholdPercent;
  }
}


class_alias(GoogleCloudBillingBudgetsV1ThresholdRule::class, 'Google_Service_CloudBillingBudget_GoogleCloudBillingBudgetsV1ThresholdRule');
