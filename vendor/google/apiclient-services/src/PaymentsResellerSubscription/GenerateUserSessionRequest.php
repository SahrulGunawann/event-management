<?php


namespace Google\Service\PaymentsResellerSubscription;

class GenerateUserSessionRequest extends \Google\Model
{
  protected $intentPayloadType = IntentPayload::class;
  protected $intentPayloadDataType = '';

  
  public function setIntentPayload(IntentPayload $intentPayload)
  {
    $this->intentPayload = $intentPayload;
  }
  
  public function getIntentPayload()
  {
    return $this->intentPayload;
  }
}


class_alias(GenerateUserSessionRequest::class, 'Google_Service_PaymentsResellerSubscription_GenerateUserSessionRequest');
