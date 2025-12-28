<?php


namespace Google\Service\AndroidPublisher;

class RevokeSubscriptionPurchaseRequest extends \Google\Model
{
  protected $revocationContextType = RevocationContext::class;
  protected $revocationContextDataType = '';

  
  public function setRevocationContext(RevocationContext $revocationContext)
  {
    $this->revocationContext = $revocationContext;
  }
  
  public function getRevocationContext()
  {
    return $this->revocationContext;
  }
}


class_alias(RevokeSubscriptionPurchaseRequest::class, 'Google_Service_AndroidPublisher_RevokeSubscriptionPurchaseRequest');
