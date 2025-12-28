<?php


namespace Google\Service\Walletobjects;

class DetailsItemInfo extends \Google\Model
{
  protected $itemType = TemplateItem::class;
  protected $itemDataType = '';

  
  public function setItem(TemplateItem $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
}


class_alias(DetailsItemInfo::class, 'Google_Service_Walletobjects_DetailsItemInfo');
