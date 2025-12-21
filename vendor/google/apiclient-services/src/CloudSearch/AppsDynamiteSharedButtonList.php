<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedButtonList extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = AppsDynamiteSharedButton::class;
  protected $buttonsDataType = 'array';
  public $buttons;

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
}


class_alias(AppsDynamiteSharedButtonList::class, 'Google_Service_CloudSearch_AppsDynamiteSharedButtonList');
