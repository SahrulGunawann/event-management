<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionRequest extends \Google\Model
{
  
  public $cancelImmediately;
  
  public $cancellationReason;

  
  public function setCancelImmediately($cancelImmediately)
  {
    $this->cancelImmediately = $cancelImmediately;
  }
  
  public function getCancelImmediately()
  {
    return $this->cancelImmediately;
  }
  
  public function setCancellationReason($cancellationReason)
  {
    $this->cancellationReason = $cancellationReason;
  }
  
  public function getCancellationReason()
  {
    return $this->cancellationReason;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionRequest');
