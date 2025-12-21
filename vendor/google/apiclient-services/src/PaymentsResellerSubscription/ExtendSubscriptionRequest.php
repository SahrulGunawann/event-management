<?php


namespace Google\Service\PaymentsResellerSubscription;

class ExtendSubscriptionRequest extends \Google\Model
{
  protected $extensionType = Extension::class;
  protected $extensionDataType = '';
  
  public $requestId;

  
  public function setExtension(Extension $extension)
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


class_alias(ExtendSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_ExtendSubscriptionRequest');
