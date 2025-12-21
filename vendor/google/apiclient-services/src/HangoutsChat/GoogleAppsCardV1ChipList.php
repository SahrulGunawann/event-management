<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ChipList extends \Google\Collection
{
  
  public const LAYOUT_LAYOUT_UNSPECIFIED = 'LAYOUT_UNSPECIFIED';
  
  public const LAYOUT_WRAPPED = 'WRAPPED';
  
  public const LAYOUT_HORIZONTAL_SCROLLABLE = 'HORIZONTAL_SCROLLABLE';
  protected $collection_key = 'chips';
  protected $chipsType = GoogleAppsCardV1Chip::class;
  protected $chipsDataType = 'array';
  
  public $layout;

  
  public function setChips($chips)
  {
    $this->chips = $chips;
  }
  
  public function getChips()
  {
    return $this->chips;
  }
  
  public function setLayout($layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
}


class_alias(GoogleAppsCardV1ChipList::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ChipList');
