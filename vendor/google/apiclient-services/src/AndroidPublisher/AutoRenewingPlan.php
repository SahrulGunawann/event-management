<?php


namespace Google\Service\AndroidPublisher;

class AutoRenewingPlan extends \Google\Model
{
  
  public $autoRenewEnabled;
  protected $installmentDetailsType = InstallmentPlan::class;
  protected $installmentDetailsDataType = '';
  protected $priceChangeDetailsType = SubscriptionItemPriceChangeDetails::class;
  protected $priceChangeDetailsDataType = '';
  protected $priceStepUpConsentDetailsType = PriceStepUpConsentDetails::class;
  protected $priceStepUpConsentDetailsDataType = '';
  protected $recurringPriceType = Money::class;
  protected $recurringPriceDataType = '';

  
  public function setAutoRenewEnabled($autoRenewEnabled)
  {
    $this->autoRenewEnabled = $autoRenewEnabled;
  }
  
  public function getAutoRenewEnabled()
  {
    return $this->autoRenewEnabled;
  }
  
  public function setInstallmentDetails(InstallmentPlan $installmentDetails)
  {
    $this->installmentDetails = $installmentDetails;
  }
  
  public function getInstallmentDetails()
  {
    return $this->installmentDetails;
  }
  
  public function setPriceChangeDetails(SubscriptionItemPriceChangeDetails $priceChangeDetails)
  {
    $this->priceChangeDetails = $priceChangeDetails;
  }
  
  public function getPriceChangeDetails()
  {
    return $this->priceChangeDetails;
  }
  
  public function setPriceStepUpConsentDetails(PriceStepUpConsentDetails $priceStepUpConsentDetails)
  {
    $this->priceStepUpConsentDetails = $priceStepUpConsentDetails;
  }
  
  public function getPriceStepUpConsentDetails()
  {
    return $this->priceStepUpConsentDetails;
  }
  
  public function setRecurringPrice(Money $recurringPrice)
  {
    $this->recurringPrice = $recurringPrice;
  }
  
  public function getRecurringPrice()
  {
    return $this->recurringPrice;
  }
}


class_alias(AutoRenewingPlan::class, 'Google_Service_AndroidPublisher_AutoRenewingPlan');
