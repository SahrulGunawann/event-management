<?php


namespace Google\Service\CloudSearch;

class Menu extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = MenuItem::class;
  protected $itemsDataType = 'array';
  
  public $label;
  
  public $name;
  protected $onChangeType = FormAction::class;
  protected $onChangeDataType = '';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnChange(FormAction $onChange)
  {
    $this->onChange = $onChange;
  }
  
  public function getOnChange()
  {
    return $this->onChange;
  }
}


class_alias(Menu::class, 'Google_Service_CloudSearch_Menu');
