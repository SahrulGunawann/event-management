<?php


namespace Google\Service\Walletobjects;

class CardRowThreeItems extends \Google\Model
{
  protected $endItemType = TemplateItem::class;
  protected $endItemDataType = '';
  protected $middleItemType = TemplateItem::class;
  protected $middleItemDataType = '';
  protected $startItemType = TemplateItem::class;
  protected $startItemDataType = '';

  
  public function setEndItem(TemplateItem $endItem)
  {
    $this->endItem = $endItem;
  }
  
  public function getEndItem()
  {
    return $this->endItem;
  }
  
  public function setMiddleItem(TemplateItem $middleItem)
  {
    $this->middleItem = $middleItem;
  }
  
  public function getMiddleItem()
  {
    return $this->middleItem;
  }
  
  public function setStartItem(TemplateItem $startItem)
  {
    $this->startItem = $startItem;
  }
  
  public function getStartItem()
  {
    return $this->startItem;
  }
}


class_alias(CardRowThreeItems::class, 'Google_Service_Walletobjects_CardRowThreeItems');
