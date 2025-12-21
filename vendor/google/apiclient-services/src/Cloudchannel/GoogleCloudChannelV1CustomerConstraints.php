<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CustomerConstraints extends \Google\Collection
{
  protected $collection_key = 'promotionalOrderTypes';
  
  public $allowedCustomerTypes;
  
  public $allowedRegions;
  
  public $promotionalOrderTypes;

  
  public function setAllowedCustomerTypes($allowedCustomerTypes)
  {
    $this->allowedCustomerTypes = $allowedCustomerTypes;
  }
  
  public function getAllowedCustomerTypes()
  {
    return $this->allowedCustomerTypes;
  }
  
  public function setAllowedRegions($allowedRegions)
  {
    $this->allowedRegions = $allowedRegions;
  }
  
  public function getAllowedRegions()
  {
    return $this->allowedRegions;
  }
  
  public function setPromotionalOrderTypes($promotionalOrderTypes)
  {
    $this->promotionalOrderTypes = $promotionalOrderTypes;
  }
  
  public function getPromotionalOrderTypes()
  {
    return $this->promotionalOrderTypes;
  }
}


class_alias(GoogleCloudChannelV1CustomerConstraints::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CustomerConstraints');
