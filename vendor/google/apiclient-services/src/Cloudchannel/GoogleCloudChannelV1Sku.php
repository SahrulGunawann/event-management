<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Sku extends \Google\Model
{
  protected $marketingInfoType = GoogleCloudChannelV1MarketingInfo::class;
  protected $marketingInfoDataType = '';
  
  public $name;
  protected $productType = GoogleCloudChannelV1Product::class;
  protected $productDataType = '';

  
  public function setMarketingInfo(GoogleCloudChannelV1MarketingInfo $marketingInfo)
  {
    $this->marketingInfo = $marketingInfo;
  }
  
  public function getMarketingInfo()
  {
    return $this->marketingInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProduct(GoogleCloudChannelV1Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
}


class_alias(GoogleCloudChannelV1Sku::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Sku');
