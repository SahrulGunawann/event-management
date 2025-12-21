<?php


namespace Google\Service\Baremetalsolution;

class ListNetworkUsageResponse extends \Google\Collection
{
  protected $collection_key = 'networks';
  protected $networksType = NetworkUsage::class;
  protected $networksDataType = 'array';

  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
}


class_alias(ListNetworkUsageResponse::class, 'Google_Service_Baremetalsolution_ListNetworkUsageResponse');
