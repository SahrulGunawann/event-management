<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RenewalSettings extends \Google\Model
{
  
  public const PAYMENT_PLAN_PAYMENT_PLAN_UNSPECIFIED = 'PAYMENT_PLAN_UNSPECIFIED';
  
  public const PAYMENT_PLAN_COMMITMENT = 'COMMITMENT';
  
  public const PAYMENT_PLAN_FLEXIBLE = 'FLEXIBLE';
  
  public const PAYMENT_PLAN_FREE = 'FREE';
  
  public const PAYMENT_PLAN_TRIAL = 'TRIAL';
  
  public const PAYMENT_PLAN_OFFLINE = 'OFFLINE';
  
  public $enableRenewal;
  protected $paymentCycleType = GoogleCloudChannelV1Period::class;
  protected $paymentCycleDataType = '';
  
  public $paymentPlan;
  
  public $resizeUnitCount;

  
  public function setEnableRenewal($enableRenewal)
  {
    $this->enableRenewal = $enableRenewal;
  }
  
  public function getEnableRenewal()
  {
    return $this->enableRenewal;
  }
  
  public function setPaymentCycle(GoogleCloudChannelV1Period $paymentCycle)
  {
    $this->paymentCycle = $paymentCycle;
  }
  
  public function getPaymentCycle()
  {
    return $this->paymentCycle;
  }
  
  public function setPaymentPlan($paymentPlan)
  {
    $this->paymentPlan = $paymentPlan;
  }
  
  public function getPaymentPlan()
  {
    return $this->paymentPlan;
  }
  
  public function setResizeUnitCount($resizeUnitCount)
  {
    $this->resizeUnitCount = $resizeUnitCount;
  }
  
  public function getResizeUnitCount()
  {
    return $this->resizeUnitCount;
  }
}


class_alias(GoogleCloudChannelV1RenewalSettings::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RenewalSettings');
