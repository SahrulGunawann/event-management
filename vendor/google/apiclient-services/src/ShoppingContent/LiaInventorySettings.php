<?php


namespace Google\Service\ShoppingContent;

class LiaInventorySettings extends \Google\Model
{
  
  public $inventoryVerificationContactEmail;
  
  public $inventoryVerificationContactName;
  
  public $inventoryVerificationContactStatus;
  
  public $status;

  
  public function setInventoryVerificationContactEmail($inventoryVerificationContactEmail)
  {
    $this->inventoryVerificationContactEmail = $inventoryVerificationContactEmail;
  }
  
  public function getInventoryVerificationContactEmail()
  {
    return $this->inventoryVerificationContactEmail;
  }
  
  public function setInventoryVerificationContactName($inventoryVerificationContactName)
  {
    $this->inventoryVerificationContactName = $inventoryVerificationContactName;
  }
  
  public function getInventoryVerificationContactName()
  {
    return $this->inventoryVerificationContactName;
  }
  
  public function setInventoryVerificationContactStatus($inventoryVerificationContactStatus)
  {
    $this->inventoryVerificationContactStatus = $inventoryVerificationContactStatus;
  }
  
  public function getInventoryVerificationContactStatus()
  {
    return $this->inventoryVerificationContactStatus;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiaInventorySettings::class, 'Google_Service_ShoppingContent_LiaInventorySettings');
