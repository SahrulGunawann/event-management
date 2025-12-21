<?php


namespace Google\Service\HangoutsChat;

class ImageButton extends \Google\Model
{
  public const ICON_ICON_UNSPECIFIED = 'ICON_UNSPECIFIED';
  public const ICON_AIRPLANE = 'AIRPLANE';
  public const ICON_BOOKMARK = 'BOOKMARK';
  public const ICON_BUS = 'BUS';
  public const ICON_CAR = 'CAR';
  public const ICON_CLOCK = 'CLOCK';
  public const ICON_CONFIRMATION_NUMBER_ICON = 'CONFIRMATION_NUMBER_ICON';
  public const ICON_DOLLAR = 'DOLLAR';
  public const ICON_DESCRIPTION = 'DESCRIPTION';
  public const ICON_EMAIL = 'EMAIL';
  public const ICON_EVENT_PERFORMER = 'EVENT_PERFORMER';
  public const ICON_EVENT_SEAT = 'EVENT_SEAT';
  public const ICON_FLIGHT_ARRIVAL = 'FLIGHT_ARRIVAL';
  public const ICON_FLIGHT_DEPARTURE = 'FLIGHT_DEPARTURE';
  public const ICON_HOTEL = 'HOTEL';
  public const ICON_HOTEL_ROOM_TYPE = 'HOTEL_ROOM_TYPE';
  public const ICON_INVITE = 'INVITE';
  public const ICON_MAP_PIN = 'MAP_PIN';
  public const ICON_MEMBERSHIP = 'MEMBERSHIP';
  public const ICON_MULTIPLE_PEOPLE = 'MULTIPLE_PEOPLE';
  public const ICON_OFFER = 'OFFER';
  public const ICON_PERSON = 'PERSON';
  public const ICON_PHONE = 'PHONE';
  public const ICON_RESTAURANT_ICON = 'RESTAURANT_ICON';
  public const ICON_SHOPPING_CART = 'SHOPPING_CART';
  public const ICON_STAR = 'STAR';
  public const ICON_STORE = 'STORE';
  public const ICON_TICKET = 'TICKET';
  public const ICON_TRAIN = 'TRAIN';
  public const ICON_VIDEO_CAMERA = 'VIDEO_CAMERA';
  public const ICON_VIDEO_PLAY = 'VIDEO_PLAY';
  
  public $icon;
  
  public $iconUrl;
  
  public $name;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';

  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(ImageButton::class, 'Google_Service_HangoutsChat_ImageButton');
