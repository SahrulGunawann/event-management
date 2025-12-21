<?php


namespace Google\Service\AndroidPublisher;

class PrepaidBasePlanType extends \Google\Model
{
  
  public const TIME_EXTENSION_TIME_EXTENSION_UNSPECIFIED = 'TIME_EXTENSION_UNSPECIFIED';
  
  public const TIME_EXTENSION_TIME_EXTENSION_ACTIVE = 'TIME_EXTENSION_ACTIVE';
  
  public const TIME_EXTENSION_TIME_EXTENSION_INACTIVE = 'TIME_EXTENSION_INACTIVE';
  
  public $billingPeriodDuration;
  
  public $timeExtension;

  
  public function setBillingPeriodDuration($billingPeriodDuration)
  {
    $this->billingPeriodDuration = $billingPeriodDuration;
  }
  
  public function getBillingPeriodDuration()
  {
    return $this->billingPeriodDuration;
  }
  
  public function setTimeExtension($timeExtension)
  {
    $this->timeExtension = $timeExtension;
  }
  
  public function getTimeExtension()
  {
    return $this->timeExtension;
  }
}


class_alias(PrepaidBasePlanType::class, 'Google_Service_AndroidPublisher_PrepaidBasePlanType');
