<?php


namespace Google\Service\MyBusinessPlaceActions;

class PlaceActionTypeMetadata extends \Google\Model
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
  
  public $displayName;
  
  public $placeActionType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPlaceActionType($placeActionType)
  {
    $this->placeActionType = $placeActionType;
  }
  
  public function getPlaceActionType()
  {
    return $this->placeActionType;
  }
}


class_alias(PlaceActionTypeMetadata::class, 'Google_Service_MyBusinessPlaceActions_PlaceActionTypeMetadata');
