<?php


namespace Google\Service\Keep;

class ListContent extends \Google\Collection
{
  protected $collection_key = 'listItems';
  protected $listItemsType = ListItem::class;
  protected $listItemsDataType = 'array';

  
  public function setListItems($listItems)
  {
    $this->listItems = $listItems;
  }
  
  public function getListItems()
  {
    return $this->listItems;
  }
}


class_alias(ListContent::class, 'Google_Service_Keep_ListContent');
