<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSelectionInput extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = AppsDynamiteSharedSelectionInputSelectionItem::class;
  protected $itemsDataType = 'array';
  public $items;
  
  public $label;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteSharedAction::class;
  protected $onChangeActionDataType = '';
  public $onChangeAction;
  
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
  
  public function setOnChangeAction(AppsDynamiteSharedAction $onChangeAction)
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


class_alias(AppsDynamiteSharedSelectionInput::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSelectionInput');
