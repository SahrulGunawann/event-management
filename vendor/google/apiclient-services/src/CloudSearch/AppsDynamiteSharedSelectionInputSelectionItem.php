<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSelectionInputSelectionItem extends \Google\Model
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


class_alias(AppsDynamiteSharedSelectionInputSelectionItem::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSelectionInputSelectionItem');
