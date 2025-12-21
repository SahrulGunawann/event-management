<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageButtonList extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = AppsDynamiteStorageButton::class;
  protected $buttonsDataType = 'array';

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
}


class_alias(AppsDynamiteStorageButtonList::class, 'Google_Service_CloudSearch_AppsDynamiteStorageButtonList');
