<?php


namespace Google\Service\ShoppingContent;

class AccountBusinessIdentity extends \Google\Model
{
  protected $blackOwnedType = AccountIdentityType::class;
  protected $blackOwnedDataType = '';
  
  public $includeForPromotions;
  protected $latinoOwnedType = AccountIdentityType::class;
  protected $latinoOwnedDataType = '';
  protected $smallBusinessType = AccountIdentityType::class;
  protected $smallBusinessDataType = '';
  protected $veteranOwnedType = AccountIdentityType::class;
  protected $veteranOwnedDataType = '';
  protected $womenOwnedType = AccountIdentityType::class;
  protected $womenOwnedDataType = '';

  
  public function setBlackOwned(AccountIdentityType $blackOwned)
  {
    $this->blackOwned = $blackOwned;
  }
  
  public function getBlackOwned()
  {
    return $this->blackOwned;
  }
  
  public function setIncludeForPromotions($includeForPromotions)
  {
    $this->includeForPromotions = $includeForPromotions;
  }
  
  public function getIncludeForPromotions()
  {
    return $this->includeForPromotions;
  }
  
  public function setLatinoOwned(AccountIdentityType $latinoOwned)
  {
    $this->latinoOwned = $latinoOwned;
  }
  
  public function getLatinoOwned()
  {
    return $this->latinoOwned;
  }
  
  public function setSmallBusiness(AccountIdentityType $smallBusiness)
  {
    $this->smallBusiness = $smallBusiness;
  }
  
  public function getSmallBusiness()
  {
    return $this->smallBusiness;
  }
  
  public function setVeteranOwned(AccountIdentityType $veteranOwned)
  {
    $this->veteranOwned = $veteranOwned;
  }
  
  public function getVeteranOwned()
  {
    return $this->veteranOwned;
  }
  
  public function setWomenOwned(AccountIdentityType $womenOwned)
  {
    $this->womenOwned = $womenOwned;
  }
  
  public function getWomenOwned()
  {
    return $this->womenOwned;
  }
}


class_alias(AccountBusinessIdentity::class, 'Google_Service_ShoppingContent_AccountBusinessIdentity');
