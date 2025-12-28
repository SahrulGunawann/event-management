<?php


namespace Google\Service\AndroidPublisher;

class CancelSubscriptionPurchaseRequest extends \Google\Model
{
  protected $cancellationContextType = CancellationContext::class;
  protected $cancellationContextDataType = '';

  
  public function setCancellationContext(CancellationContext $cancellationContext)
  {
    $this->cancellationContext = $cancellationContext;
  }
  
  public function getCancellationContext()
  {
    return $this->cancellationContext;
  }
}


class_alias(CancelSubscriptionPurchaseRequest::class, 'Google_Service_AndroidPublisher_CancelSubscriptionPurchaseRequest');
