<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DocumentInfo extends \Google\Collection
{
  protected $collection_key = 'promotionIds';
  
  public $conversionValue;
  
  public $id;
  
  public $joined;
  
  public $name;
  
  public $promotionIds;
  
  public $quantity;
  
  public $uri;

  
  public function setConversionValue($conversionValue)
  {
    $this->conversionValue = $conversionValue;
  }
  
  public function getConversionValue()
  {
    return $this->conversionValue;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJoined($joined)
  {
    $this->joined = $joined;
  }
  
  public function getJoined()
  {
    return $this->joined;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPromotionIds($promotionIds)
  {
    $this->promotionIds = $promotionIds;
  }
  
  public function getPromotionIds()
  {
    return $this->promotionIds;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DocumentInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DocumentInfo');
