<?php


namespace Google\Service\PaymentsResellerSubscription;

class CancelSubscriptionRequest extends \Google\Model
{
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_UNSPECIFIED = 'CANCELLATION_REASON_UNSPECIFIED';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_FRAUD = 'CANCELLATION_REASON_FRAUD';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_REMORSE = 'CANCELLATION_REASON_REMORSE';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_ACCIDENTAL_PURCHASE = 'CANCELLATION_REASON_ACCIDENTAL_PURCHASE';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_PAST_DUE = 'CANCELLATION_REASON_PAST_DUE';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_ACCOUNT_CLOSED = 'CANCELLATION_REASON_ACCOUNT_CLOSED';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_UPGRADE_DOWNGRADE = 'CANCELLATION_REASON_UPGRADE_DOWNGRADE';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_USER_DELINQUENCY = 'CANCELLATION_REASON_USER_DELINQUENCY';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_SYSTEM_ERROR = 'CANCELLATION_REASON_SYSTEM_ERROR';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_SYSTEM_CANCEL = 'CANCELLATION_REASON_SYSTEM_CANCEL';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_BILLING_SYSTEM_SWITCH = 'CANCELLATION_REASON_BILLING_SYSTEM_SWITCH';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_OTHER = 'CANCELLATION_REASON_OTHER';
  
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


class_alias(CancelSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_CancelSubscriptionRequest');
