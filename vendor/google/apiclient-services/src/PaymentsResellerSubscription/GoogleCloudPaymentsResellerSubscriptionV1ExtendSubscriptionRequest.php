<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionRequest extends \Google\Model
{
  protected $extensionType = GoogleCloudPaymentsResellerSubscriptionV1Extension::class;
  protected $extensionDataType = '';
  
  public $requestId;

  
  public function setExtension(GoogleCloudPaymentsResellerSubscriptionV1Extension $extension)
  {
    $this->extension = $extension;
  }
  
  public function getExtension()
  {
    return $this->extension;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionRequest');
