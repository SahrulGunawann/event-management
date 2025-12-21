<?php


namespace Google\Service\SubscriptionLinking;

class ReaderEntitlements extends \Google\Collection
{
  protected $collection_key = 'entitlements';
  protected $entitlementsType = Entitlement::class;
  protected $entitlementsDataType = 'array';
  
  public $name;

  
  public function setEntitlements($entitlements)
  {
    $this->entitlements = $entitlements;
  }
  
  public function getEntitlements()
  {
    return $this->entitlements;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ReaderEntitlements::class, 'Google_Service_SubscriptionLinking_ReaderEntitlements');
