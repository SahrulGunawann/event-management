<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Offer extends \Google\Collection
{
  protected $collection_key = 'priceByResources';
  protected $constraintsType = GoogleCloudChannelV1Constraints::class;
  protected $constraintsDataType = '';
  
  public $dealCode;
  
  public $endTime;
  protected $marketingInfoType = GoogleCloudChannelV1MarketingInfo::class;
  protected $marketingInfoDataType = '';
  
  public $name;
  protected $parameterDefinitionsType = GoogleCloudChannelV1ParameterDefinition::class;
  protected $parameterDefinitionsDataType = 'array';
  protected $planType = GoogleCloudChannelV1Plan::class;
  protected $planDataType = '';
  protected $priceByResourcesType = GoogleCloudChannelV1PriceByResource::class;
  protected $priceByResourcesDataType = 'array';
  protected $skuType = GoogleCloudChannelV1Sku::class;
  protected $skuDataType = '';
  
  public $startTime;

  
  public function setConstraints(GoogleCloudChannelV1Constraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setDealCode($dealCode)
  {
    $this->dealCode = $dealCode;
  }
  
  public function getDealCode()
  {
    return $this->dealCode;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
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
  
  public function setParameterDefinitions($parameterDefinitions)
  {
    $this->parameterDefinitions = $parameterDefinitions;
  }
  
  public function getParameterDefinitions()
  {
    return $this->parameterDefinitions;
  }
  
  public function setPlan(GoogleCloudChannelV1Plan $plan)
  {
    $this->plan = $plan;
  }
  
  public function getPlan()
  {
    return $this->plan;
  }
  
  public function setPriceByResources($priceByResources)
  {
    $this->priceByResources = $priceByResources;
  }
  
  public function getPriceByResources()
  {
    return $this->priceByResources;
  }
  
  public function setSku(GoogleCloudChannelV1Sku $sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudChannelV1Offer::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Offer');
