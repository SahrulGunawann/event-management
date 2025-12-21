<?php


namespace Google\Service\AndroidPublisher;

class PriceStepUpConsentDetails extends \Google\Model
{
  
  public const STATE_CONSENT_STATE_UNSPECIFIED = 'CONSENT_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_CONFIRMED = 'CONFIRMED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $consentDeadlineTime;
  protected $newPriceType = Money::class;
  protected $newPriceDataType = '';
  
  public $state;

  
  public function setConsentDeadlineTime($consentDeadlineTime)
  {
    $this->consentDeadlineTime = $consentDeadlineTime;
  }
  
  public function getConsentDeadlineTime()
  {
    return $this->consentDeadlineTime;
  }
  
  public function setNewPrice(Money $newPrice)
  {
    $this->newPrice = $newPrice;
  }
  
  public function getNewPrice()
  {
    return $this->newPrice;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PriceStepUpConsentDetails::class, 'Google_Service_AndroidPublisher_PriceStepUpConsentDetails');
