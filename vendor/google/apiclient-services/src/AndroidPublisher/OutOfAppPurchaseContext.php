<?php


namespace Google\Service\AndroidPublisher;

class OutOfAppPurchaseContext extends \Google\Model
{
  protected $expiredExternalAccountIdentifiersType = ExternalAccountIdentifiers::class;
  protected $expiredExternalAccountIdentifiersDataType = '';
  
  public $expiredPurchaseToken;

  
  public function setExpiredExternalAccountIdentifiers(ExternalAccountIdentifiers $expiredExternalAccountIdentifiers)
  {
    $this->expiredExternalAccountIdentifiers = $expiredExternalAccountIdentifiers;
  }
  
  public function getExpiredExternalAccountIdentifiers()
  {
    return $this->expiredExternalAccountIdentifiers;
  }
  
  public function setExpiredPurchaseToken($expiredPurchaseToken)
  {
    $this->expiredPurchaseToken = $expiredPurchaseToken;
  }
  
  public function getExpiredPurchaseToken()
  {
    return $this->expiredPurchaseToken;
  }
}


class_alias(OutOfAppPurchaseContext::class, 'Google_Service_AndroidPublisher_OutOfAppPurchaseContext');
