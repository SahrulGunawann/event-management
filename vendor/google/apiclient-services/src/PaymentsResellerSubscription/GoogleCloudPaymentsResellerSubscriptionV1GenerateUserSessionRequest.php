<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionRequest extends \Google\Model
{
  protected $intentPayloadType = GoogleCloudPaymentsResellerSubscriptionV1IntentPayload::class;
  protected $intentPayloadDataType = '';

  
  public function setIntentPayload(GoogleCloudPaymentsResellerSubscriptionV1IntentPayload $intentPayload)
  {
    $this->intentPayload = $intentPayload;
  }
  
  public function getIntentPayload()
  {
    return $this->intentPayload;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionRequest::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionRequest');
