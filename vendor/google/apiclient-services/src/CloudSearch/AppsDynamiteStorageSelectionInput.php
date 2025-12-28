<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageSelectionInput extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = AppsDynamiteStorageSelectionInputSelectionItem::class;
  protected $itemsDataType = 'array';
  
  public $label;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteStorageAction::class;
  protected $onChangeActionDataType = '';
  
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
  
  public function setOnChangeAction(AppsDynamiteStorageAction $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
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


class_alias(AppsDynamiteStorageSelectionInput::class, 'Google_Service_CloudSearch_AppsDynamiteStorageSelectionInput');
