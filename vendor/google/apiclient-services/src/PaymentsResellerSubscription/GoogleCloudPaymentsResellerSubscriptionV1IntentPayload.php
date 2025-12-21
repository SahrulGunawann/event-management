<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1IntentPayload extends \Google\Model
{
  protected $createIntentType = GoogleCloudPaymentsResellerSubscriptionV1CreateSubscriptionIntent::class;
  protected $createIntentDataType = '';
  protected $entitleIntentType = GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionIntent::class;
  protected $entitleIntentDataType = '';

  
  public function setCreateIntent(GoogleCloudPaymentsResellerSubscriptionV1CreateSubscriptionIntent $createIntent)
  {
    $this->createIntent = $createIntent;
  }
  
  public function getCreateIntent()
  {
    return $this->createIntent;
  }
  
  public function setEntitleIntent(GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionIntent $entitleIntent)
  {
    $this->entitleIntent = $entitleIntent;
  }
  
  public function getEntitleIntent()
  {
    return $this->entitleIntent;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1IntentPayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1IntentPayload');
