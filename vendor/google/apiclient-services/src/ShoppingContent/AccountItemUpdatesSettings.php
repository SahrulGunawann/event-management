<?php


namespace Google\Service\ShoppingContent;

class AccountItemUpdatesSettings extends \Google\Model
{
  
  public $allowAvailabilityUpdates;
  
  public $allowConditionUpdates;
  
  public $allowPriceUpdates;
  
  public $allowStrictAvailabilityUpdates;

  
  public function setAllowAvailabilityUpdates($allowAvailabilityUpdates)
  {
    $this->allowAvailabilityUpdates = $allowAvailabilityUpdates;
  }
  
  public function getAllowAvailabilityUpdates()
  {
    return $this->allowAvailabilityUpdates;
  }
  
  public function setAllowConditionUpdates($allowConditionUpdates)
  {
    $this->allowConditionUpdates = $allowConditionUpdates;
  }
  
  public function getAllowConditionUpdates()
  {
    return $this->allowConditionUpdates;
  }
  
  public function setAllowPriceUpdates($allowPriceUpdates)
  {
    $this->allowPriceUpdates = $allowPriceUpdates;
  }
  
  public function getAllowPriceUpdates()
  {
    return $this->allowPriceUpdates;
  }
  
  public function setAllowStrictAvailabilityUpdates($allowStrictAvailabilityUpdates)
  {
    $this->allowStrictAvailabilityUpdates = $allowStrictAvailabilityUpdates;
  }
  
  public function getAllowStrictAvailabilityUpdates()
  {
    return $this->allowStrictAvailabilityUpdates;
  }
}


class_alias(AccountItemUpdatesSettings::class, 'Google_Service_ShoppingContent_AccountItemUpdatesSettings');
