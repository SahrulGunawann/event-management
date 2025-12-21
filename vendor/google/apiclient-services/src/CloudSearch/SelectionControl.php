<?php


namespace Google\Service\CloudSearch;

class SelectionControl extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = SelectionItem::class;
  protected $itemsDataType = 'array';
  
  public $label;
  
  public $name;
  protected $onChangeType = FormAction::class;
  protected $onChangeDataType = '';
  
  public $type;

  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SelectionControl::class, 'Google_Service_CloudSearch_SelectionControl');
