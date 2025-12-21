<?php


namespace Google\Service\PaymentsResellerSubscription;

class IntentPayload extends \Google\Model
{
  protected $createIntentType = CreateSubscriptionIntent::class;
  protected $createIntentDataType = '';
  protected $entitleIntentType = EntitleSubscriptionIntent::class;
  protected $entitleIntentDataType = '';
  protected $intentOptionsType = IntentPayloadIntentOptions::class;
  protected $intentOptionsDataType = '';

  
  public function setCreateIntent(CreateSubscriptionIntent $createIntent)
  {
    $this->createIntent = $createIntent;
  }
  
  public function getCreateIntent()
  {
    return $this->createIntent;
  }
  
  public function setEntitleIntent(EntitleSubscriptionIntent $entitleIntent)
  {
    $this->entitleIntent = $entitleIntent;
  }
  
  public function getEntitleIntent()
  {
    return $this->entitleIntent;
  }
  
  public function setIntentOptions(IntentPayloadIntentOptions $intentOptions)
  {
    $this->intentOptions = $intentOptions;
  }
  
  public function getIntentOptions()
  {
    return $this->intentOptions;
  }
}


class_alias(IntentPayload::class, 'Google_Service_PaymentsResellerSubscription_IntentPayload');
