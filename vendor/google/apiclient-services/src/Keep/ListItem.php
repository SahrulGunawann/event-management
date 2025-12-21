<?php


namespace Google\Service\Keep;

class ListItem extends \Google\Collection
{
  protected $collection_key = 'childListItems';
  
  public $checked;
  protected $childListItemsType = ListItem::class;
  protected $childListItemsDataType = 'array';
  protected $textType = TextContent::class;
  protected $textDataType = '';

  
  public function setChecked($checked)
  {
    $this->checked = $checked;
  }
  
  public function getChecked()
  {
    return $this->checked;
  }
  
  public function setChildListItems($childListItems)
  {
    $this->childListItems = $childListItems;
  }
  
  public function getChildListItems()
  {
    return $this->childListItems;
  }
  
  public function setText(TextContent $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(ListItem::class, 'Google_Service_Keep_ListItem');
