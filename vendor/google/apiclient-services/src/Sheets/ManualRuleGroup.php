<?php


namespace Google\Service\Sheets;

class ManualRuleGroup extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $groupNameType = ExtendedValue::class;
  protected $groupNameDataType = '';
  protected $itemsType = ExtendedValue::class;
  protected $itemsDataType = 'array';

  
  public function setGroupName(ExtendedValue $groupName)
  {
    $this->groupName = $groupName;
  }
  
  public function getGroupName()
  {
    return $this->groupName;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(ManualRuleGroup::class, 'Google_Service_Sheets_ManualRuleGroup');
