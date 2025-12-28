<?php


namespace Google\Service\Cloudbilling;

class BillingAccount extends \Google\Model
{
  
  public $currencyCode;
  
  public $displayName;
  
  public $masterBillingAccount;
  
  public $name;
  
  public $open;
  
  public $parent;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMasterBillingAccount($masterBillingAccount)
  {
    $this->masterBillingAccount = $masterBillingAccount;
  }
  
  public function getMasterBillingAccount()
  {
    return $this->masterBillingAccount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOpen($open)
  {
    $this->open = $open;
  }
  
  public function getOpen()
  {
    return $this->open;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(BillingAccount::class, 'Google_Service_Cloudbilling_BillingAccount');
