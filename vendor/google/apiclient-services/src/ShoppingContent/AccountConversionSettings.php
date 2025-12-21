<?php


namespace Google\Service\ShoppingContent;

class AccountConversionSettings extends \Google\Model
{
  
  public $freeListingsAutoTaggingEnabled;

  
  public function setFreeListingsAutoTaggingEnabled($freeListingsAutoTaggingEnabled)
  {
    $this->freeListingsAutoTaggingEnabled = $freeListingsAutoTaggingEnabled;
  }
  
  public function getFreeListingsAutoTaggingEnabled()
  {
    return $this->freeListingsAutoTaggingEnabled;
  }
}


class_alias(AccountConversionSettings::class, 'Google_Service_ShoppingContent_AccountConversionSettings');
