<?php


namespace Google\Service\Drive;

class AppList extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $defaultAppIds;
  protected $itemsType = App::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $selfLink;

  
  public function setDefaultAppIds($defaultAppIds)
  {
    $this->defaultAppIds = $defaultAppIds;
  }
  
  public function getDefaultAppIds()
  {
    return $this->defaultAppIds;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(AppList::class, 'Google_Service_Drive_AppList');
