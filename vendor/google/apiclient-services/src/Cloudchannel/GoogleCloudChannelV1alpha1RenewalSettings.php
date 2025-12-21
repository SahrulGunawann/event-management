<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1RenewalSettings extends \Google\Model
{
  
  public const PAYMENT_OPTION_PAYMENT_OPTION_UNSPECIFIED = 'PAYMENT_OPTION_UNSPECIFIED';
  
  public const PAYMENT_OPTION_ANNUAL = 'ANNUAL';
  
  public const PAYMENT_OPTION_MONTHLY = 'MONTHLY';
  
  public const PAYMENT_PLAN_PAYMENT_PLAN_UNSPECIFIED = 'PAYMENT_PLAN_UNSPECIFIED';
  
  public const PAYMENT_PLAN_COMMITMENT = 'COMMITMENT';
  
  public const PAYMENT_PLAN_FLEXIBLE = 'FLEXIBLE';
  
  public const PAYMENT_PLAN_FREE = 'FREE';
  
  public const PAYMENT_PLAN_TRIAL = 'TRIAL';
  
  public const PAYMENT_PLAN_OFFLINE = 'OFFLINE';
  
  public $disableCommitment;
  
  public $enableRenewal;
  protected $paymentCycleType = GoogleCloudChannelV1alpha1Period::class;
  protected $paymentCycleDataType = '';
  
  public $paymentOption;
  
  public $paymentPlan;
  
  public $resizeUnitCount;
  
  public $scheduledRenewalOffer;

  
  public function setDisableCommitment($disableCommitment)
  {
    $this->disableCommitment = $disableCommitment;
  }
  
  public function getDisableCommitment()
  {
    return $this->disableCommitment;
  }
  
  public function setEnableRenewal($enableRenewal)
  {
    $this->enableRenewal = $enableRenewal;
  }
  
  public function getEnableRenewal()
  {
    return $this->enableRenewal;
  }
  
  public function setPaymentCycle(GoogleCloudChannelV1alpha1Period $paymentCycle)
  {
    $this->paymentCycle = $paymentCycle;
  }
  
  public function getPaymentCycle()
  {
    return $this->paymentCycle;
  }
  
  public function setPaymentOption($paymentOption)
  {
    $this->paymentOption = $paymentOption;
  }
  
  public function getPaymentOption()
  {
    return $this->paymentOption;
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
  
  public function setScheduledRenewalOffer($scheduledRenewalOffer)
  {
    $this->scheduledRenewalOffer = $scheduledRenewalOffer;
  }
  
  public function getScheduledRenewalOffer()
  {
    return $this->scheduledRenewalOffer;
  }
}


class_alias(GoogleCloudChannelV1alpha1RenewalSettings::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1RenewalSettings');
