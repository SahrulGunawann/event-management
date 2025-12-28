<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionDeferralInfo extends \Google\Model
{
  
  public $desiredExpiryTimeMillis;
  
  public $expectedExpiryTimeMillis;

  
  public function setDesiredExpiryTimeMillis($desiredExpiryTimeMillis)
  {
    $this->desiredExpiryTimeMillis = $desiredExpiryTimeMillis;
  }
  
  public function getDesiredExpiryTimeMillis()
  {
    return $this->desiredExpiryTimeMillis;
  }
  
  public function setExpectedExpiryTimeMillis($expectedExpiryTimeMillis)
  {
    $this->expectedExpiryTimeMillis = $expectedExpiryTimeMillis;
  }
  
  public function getExpectedExpiryTimeMillis()
  {
    return $this->expectedExpiryTimeMillis;
  }
}


class_alias(SubscriptionDeferralInfo::class, 'Google_Service_AndroidPublisher_SubscriptionDeferralInfo');
