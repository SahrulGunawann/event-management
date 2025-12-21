<?php


namespace Google\Service\AndroidEnterprise;

class EntitlementsListResponse extends \Google\Collection
{
  protected $collection_key = 'entitlement';
  protected $entitlementType = Entitlement::class;
  protected $entitlementDataType = 'array';

  
  public function setEntitlement($entitlement)
  {
    $this->entitlement = $entitlement;
  }
  
  public function getEntitlement()
  {
    return $this->entitlement;
  }
}


class_alias(EntitlementsListResponse::class, 'Google_Service_AndroidEnterprise_EntitlementsListResponse');
