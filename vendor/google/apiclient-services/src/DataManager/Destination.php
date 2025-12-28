<?php


namespace Google\Service\DataManager;

class Destination extends \Google\Model
{
  protected $linkedAccountType = ProductAccount::class;
  protected $linkedAccountDataType = '';
  protected $loginAccountType = ProductAccount::class;
  protected $loginAccountDataType = '';
  protected $operatingAccountType = ProductAccount::class;
  protected $operatingAccountDataType = '';
  
  public $productDestinationId;
  
  public $reference;

  
  public function setLinkedAccount(ProductAccount $linkedAccount)
  {
    $this->linkedAccount = $linkedAccount;
  }
  
  public function getLinkedAccount()
  {
    return $this->linkedAccount;
  }
  
  public function setLoginAccount(ProductAccount $loginAccount)
  {
    $this->loginAccount = $loginAccount;
  }
  
  public function getLoginAccount()
  {
    return $this->loginAccount;
  }
  
  public function setOperatingAccount(ProductAccount $operatingAccount)
  {
    $this->operatingAccount = $operatingAccount;
  }
  
  public function getOperatingAccount()
  {
    return $this->operatingAccount;
  }
  
  public function setProductDestinationId($productDestinationId)
  {
    $this->productDestinationId = $productDestinationId;
  }
  
  public function getProductDestinationId()
  {
    return $this->productDestinationId;
  }
  
  public function setReference($reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(Destination::class, 'Google_Service_DataManager_Destination');
