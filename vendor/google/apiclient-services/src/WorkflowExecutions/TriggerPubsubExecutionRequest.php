<?php


namespace Google\Service\WorkflowExecutions;

class TriggerPubsubExecutionRequest extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "gCPCloudEventsMode" => "GCPCloudEventsMode",
  ];
  
  public $gCPCloudEventsMode;
  
  public $deliveryAttempt;
  protected $messageType = PubsubMessage::class;
  protected $messageDataType = '';
  
  public $subscription;

  
  public function setGCPCloudEventsMode($gCPCloudEventsMode)
  {
    $this->gCPCloudEventsMode = $gCPCloudEventsMode;
  }
  
  public function getGCPCloudEventsMode()
  {
    return $this->gCPCloudEventsMode;
  }
  
  public function setDeliveryAttempt($deliveryAttempt)
  {
    $this->deliveryAttempt = $deliveryAttempt;
  }
  
  public function getDeliveryAttempt()
  {
    return $this->deliveryAttempt;
  }
  
  public function setMessage(PubsubMessage $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSubscription($subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
}


class_alias(TriggerPubsubExecutionRequest::class, 'Google_Service_WorkflowExecutions_TriggerPubsubExecutionRequest');
