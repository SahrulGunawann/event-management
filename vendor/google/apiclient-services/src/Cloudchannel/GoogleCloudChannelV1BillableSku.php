<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1BillableSku extends \Google\Model
{
  
  public $service;
  
  public $serviceDisplayName;
  
  public $sku;
  
  public $skuDisplayName;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceDisplayName($serviceDisplayName)
  {
    $this->serviceDisplayName = $serviceDisplayName;
  }
  
  public function getServiceDisplayName()
  {
    return $this->serviceDisplayName;
  }
  
  public function setSku($sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
  
  public function setSkuDisplayName($skuDisplayName)
  {
    $this->skuDisplayName = $skuDisplayName;
  }
  
  public function getSkuDisplayName()
  {
    return $this->skuDisplayName;
  }
}


class_alias(GoogleCloudChannelV1BillableSku::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1BillableSku');
