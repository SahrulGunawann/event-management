<?php


namespace Google\Service\Walletobjects;

class CardRowTwoItems extends \Google\Model
{
  protected $endItemType = TemplateItem::class;
  protected $endItemDataType = '';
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
  
  public function setStartItem(TemplateItem $startItem)
  {
    $this->startItem = $startItem;
  }
  
  public function getStartItem()
  {
    return $this->startItem;
  }
}


class_alias(CardRowTwoItems::class, 'Google_Service_Walletobjects_CardRowTwoItems');
