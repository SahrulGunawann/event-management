<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesListAccessibleCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $resourceNames;

  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesListAccessibleCustomersResponse::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesListAccessibleCustomersResponse');
