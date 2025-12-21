<?php


namespace Google\Service\MyBusinessPlaceActions;

class PlaceActionLink extends \Google\Model
{
  
  public const PLACE_ACTION_TYPE_PLACE_ACTION_TYPE_UNSPECIFIED = 'PLACE_ACTION_TYPE_UNSPECIFIED';
  
  public const PLACE_ACTION_TYPE_APPOINTMENT = 'APPOINTMENT';
  
  public const PLACE_ACTION_TYPE_ONLINE_APPOINTMENT = 'ONLINE_APPOINTMENT';
  
  public const PLACE_ACTION_TYPE_DINING_RESERVATION = 'DINING_RESERVATION';
  
  public const PLACE_ACTION_TYPE_FOOD_ORDERING = 'FOOD_ORDERING';
  
  public const PLACE_ACTION_TYPE_FOOD_DELIVERY = 'FOOD_DELIVERY';
  
  public const PLACE_ACTION_TYPE_FOOD_TAKEOUT = 'FOOD_TAKEOUT';
  
  public const PLACE_ACTION_TYPE_SHOP_ONLINE = 'SHOP_ONLINE';
  
  public const PLACE_ACTION_TYPE_SOLOPRENEUR_APPOINTMENT = 'SOLOPRENEUR_APPOINTMENT';
  
  public const PROVIDER_TYPE_PROVIDER_TYPE_UNSPECIFIED = 'PROVIDER_TYPE_UNSPECIFIED';
  
  public const PROVIDER_TYPE_MERCHANT = 'MERCHANT';
  
  public const PROVIDER_TYPE_AGGREGATOR_3P = 'AGGREGATOR_3P';
  
  public $createTime;
  
  public $isEditable;
  
  public $isPreferred;
  
  public $name;
  
  public $placeActionType;
  
  public $providerType;
  
  public $updateTime;
  
  public $uri;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setIsEditable($isEditable)
  {
    $this->isEditable = $isEditable;
  }
  
  public function getIsEditable()
  {
    return $this->isEditable;
  }
  
  public function setIsPreferred($isPreferred)
  {
    $this->isPreferred = $isPreferred;
  }
  
  public function getIsPreferred()
  {
    return $this->isPreferred;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaceActionType($placeActionType)
  {
    $this->placeActionType = $placeActionType;
  }
  
  public function getPlaceActionType()
  {
    return $this->placeActionType;
  }
  
  public function setProviderType($providerType)
  {
    $this->providerType = $providerType;
  }
  
  public function getProviderType()
  {
    return $this->providerType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(PlaceActionLink::class, 'Google_Service_MyBusinessPlaceActions_PlaceActionLink');
