<?php


namespace Google\Service\AndroidPublisher;

class CancellationContext extends \Google\Model
{
  
  public const CANCELLATION_TYPE_CANCELLATION_TYPE_UNSPECIFIED = 'CANCELLATION_TYPE_UNSPECIFIED';
  
  public const CANCELLATION_TYPE_USER_REQUESTED_STOP_RENEWALS = 'USER_REQUESTED_STOP_RENEWALS';
  
  public const CANCELLATION_TYPE_DEVELOPER_REQUESTED_STOP_PAYMENTS = 'DEVELOPER_REQUESTED_STOP_PAYMENTS';
  
  public $cancellationType;

  
  public function setCancellationType($cancellationType)
  {
    $this->cancellationType = $cancellationType;
  }
  
  public function getCancellationType()
  {
    return $this->cancellationType;
  }
}


class_alias(CancellationContext::class, 'Google_Service_AndroidPublisher_CancellationContext');
