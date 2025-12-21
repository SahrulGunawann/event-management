<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Plan extends \Google\Model
{
  
  public const PAYMENT_PLAN_PAYMENT_PLAN_UNSPECIFIED = 'PAYMENT_PLAN_UNSPECIFIED';
  
  public const PAYMENT_PLAN_COMMITMENT = 'COMMITMENT';
  
  public const PAYMENT_PLAN_FLEXIBLE = 'FLEXIBLE';
  
  public const PAYMENT_PLAN_FREE = 'FREE';
  
  public const PAYMENT_PLAN_TRIAL = 'TRIAL';
  
  public const PAYMENT_PLAN_OFFLINE = 'OFFLINE';
  
  public const PAYMENT_TYPE_PAYMENT_TYPE_UNSPECIFIED = 'PAYMENT_TYPE_UNSPECIFIED';
  
  public const PAYMENT_TYPE_PREPAY = 'PREPAY';
  
  public const PAYMENT_TYPE_POSTPAY = 'POSTPAY';
  
  public $billingAccount;
  protected $paymentCycleType = GoogleCloudChannelV1Period::class;
  protected $paymentCycleDataType = '';
  
  public $paymentPlan;
  
  public $paymentType;
  protected $trialPeriodType = GoogleCloudChannelV1Period::class;
  protected $trialPeriodDataType = '';

  
  public function setBillingAccount($billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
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
  
  public function setPaymentType($paymentType)
  {
    $this->paymentType = $paymentType;
  }
  
  public function getPaymentType()
  {
    return $this->paymentType;
  }
  
  public function setTrialPeriod(GoogleCloudChannelV1Period $trialPeriod)
  {
    $this->trialPeriod = $trialPeriod;
  }
  
  public function getTrialPeriod()
  {
    return $this->trialPeriod;
  }
}


class_alias(GoogleCloudChannelV1Plan::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Plan');
