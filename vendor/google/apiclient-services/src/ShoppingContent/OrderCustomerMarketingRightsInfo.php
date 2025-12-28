<?php


namespace Google\Service\ShoppingContent;

class OrderCustomerMarketingRightsInfo extends \Google\Model
{
  
  public $explicitMarketingPreference;
  
  public $lastUpdatedTimestamp;
  
  public $marketingEmailAddress;

  
  public function setExplicitMarketingPreference($explicitMarketingPreference)
  {
    $this->explicitMarketingPreference = $explicitMarketingPreference;
  }
  
  public function getExplicitMarketingPreference()
  {
    return $this->explicitMarketingPreference;
  }
  
  public function setLastUpdatedTimestamp($lastUpdatedTimestamp)
  {
    $this->lastUpdatedTimestamp = $lastUpdatedTimestamp;
  }
  
  public function getLastUpdatedTimestamp()
  {
    return $this->lastUpdatedTimestamp;
  }
  
  public function setMarketingEmailAddress($marketingEmailAddress)
  {
    $this->marketingEmailAddress = $marketingEmailAddress;
  }
  
  public function getMarketingEmailAddress()
  {
    return $this->marketingEmailAddress;
  }
}


class_alias(OrderCustomerMarketingRightsInfo::class, 'Google_Service_ShoppingContent_OrderCustomerMarketingRightsInfo');
