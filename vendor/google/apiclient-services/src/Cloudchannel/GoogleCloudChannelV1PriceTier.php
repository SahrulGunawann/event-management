<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1PriceTier extends \Google\Model
{
  
  public $firstResource;
  
  public $lastResource;
  protected $priceType = GoogleCloudChannelV1Price::class;
  protected $priceDataType = '';

  
  public function setFirstResource($firstResource)
  {
    $this->firstResource = $firstResource;
  }
  
  public function getFirstResource()
  {
    return $this->firstResource;
  }
  
  public function setLastResource($lastResource)
  {
    $this->lastResource = $lastResource;
  }
  
  public function getLastResource()
  {
    return $this->lastResource;
  }
  
  public function setPrice(GoogleCloudChannelV1Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
}


class_alias(GoogleCloudChannelV1PriceTier::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1PriceTier');
