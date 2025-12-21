<?php


namespace Google\Service\ShoppingContent;

class AccountAutomaticImprovements extends \Google\Model
{
  protected $imageImprovementsType = AccountImageImprovements::class;
  protected $imageImprovementsDataType = '';
  protected $itemUpdatesType = AccountItemUpdates::class;
  protected $itemUpdatesDataType = '';
  protected $shippingImprovementsType = AccountShippingImprovements::class;
  protected $shippingImprovementsDataType = '';

  
  public function setImageImprovements(AccountImageImprovements $imageImprovements)
  {
    $this->imageImprovements = $imageImprovements;
  }
  
  public function getImageImprovements()
  {
    return $this->imageImprovements;
  }
  
  public function setItemUpdates(AccountItemUpdates $itemUpdates)
  {
    $this->itemUpdates = $itemUpdates;
  }
  
  public function getItemUpdates()
  {
    return $this->itemUpdates;
  }
  
  public function setShippingImprovements(AccountShippingImprovements $shippingImprovements)
  {
    $this->shippingImprovements = $shippingImprovements;
  }
  
  public function getShippingImprovements()
  {
    return $this->shippingImprovements;
  }
}


class_alias(AccountAutomaticImprovements::class, 'Google_Service_ShoppingContent_AccountAutomaticImprovements');
