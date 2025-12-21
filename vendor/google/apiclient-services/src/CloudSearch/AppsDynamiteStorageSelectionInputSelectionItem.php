<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageSelectionInputSelectionItem extends \Google\Model
{
  
  public $selected;
  
  public $text;
  
  public $value;

  
  public function setSelected($selected)
  {
    $this->selected = $selected;
  }
  
  public function getSelected()
  {
    return $this->selected;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AppsDynamiteStorageSelectionInputSelectionItem::class, 'Google_Service_CloudSearch_AppsDynamiteStorageSelectionInputSelectionItem');
