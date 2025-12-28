<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1PriceByResource extends \Google\Collection
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_SEAT = 'SEAT';
  
  public const RESOURCE_TYPE_MAU = 'MAU';
  
  public const RESOURCE_TYPE_GB = 'GB';
  
  public const RESOURCE_TYPE_LICENSED_USER = 'LICENSED_USER';
  
  public const RESOURCE_TYPE_MINUTES = 'MINUTES';
  
  public const RESOURCE_TYPE_IAAS_USAGE = 'IAAS_USAGE';
  
  public const RESOURCE_TYPE_SUBSCRIPTION = 'SUBSCRIPTION';
  protected $collection_key = 'pricePhases';
  protected $priceType = GoogleCloudChannelV1Price::class;
  protected $priceDataType = '';
  protected $pricePhasesType = GoogleCloudChannelV1PricePhase::class;
  protected $pricePhasesDataType = 'array';
  
  public $resourceType;

  
  public function setPrice(GoogleCloudChannelV1Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setPricePhases($pricePhases)
  {
    $this->pricePhases = $pricePhases;
  }
  
  public function getPricePhases()
  {
    return $this->pricePhases;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(GoogleCloudChannelV1PriceByResource::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1PriceByResource');
