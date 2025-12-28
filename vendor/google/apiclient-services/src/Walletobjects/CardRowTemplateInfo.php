<?php


namespace Google\Service\Walletobjects;

class CardRowTemplateInfo extends \Google\Model
{
  protected $oneItemType = CardRowOneItem::class;
  protected $oneItemDataType = '';
  protected $threeItemsType = CardRowThreeItems::class;
  protected $threeItemsDataType = '';
  protected $twoItemsType = CardRowTwoItems::class;
  protected $twoItemsDataType = '';

  
  public function setOneItem(CardRowOneItem $oneItem)
  {
    $this->oneItem = $oneItem;
  }
  
  public function getOneItem()
  {
    return $this->oneItem;
  }
  
  public function setThreeItems(CardRowThreeItems $threeItems)
  {
    $this->threeItems = $threeItems;
  }
  
  public function getThreeItems()
  {
    return $this->threeItems;
  }
  
  public function setTwoItems(CardRowTwoItems $twoItems)
  {
    $this->twoItems = $twoItems;
  }
  
  public function getTwoItems()
  {
    return $this->twoItems;
  }
}


class_alias(CardRowTemplateInfo::class, 'Google_Service_Walletobjects_CardRowTemplateInfo');
