<?php


namespace Google\Service\PaymentsResellerSubscription;

class IntentPayloadIntentOptions extends \Google\Model
{
  
  public $enableOfferOverride;

  
  public function setEnableOfferOverride($enableOfferOverride)
  {
    $this->enableOfferOverride = $enableOfferOverride;
  }
  
  public function getEnableOfferOverride()
  {
    return $this->enableOfferOverride;
  }
}


class_alias(IntentPayloadIntentOptions::class, 'Google_Service_PaymentsResellerSubscription_IntentPayloadIntentOptions');
