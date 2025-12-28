<?php


namespace Google\Service\ShoppingContent;

class OrderPromotion extends \Google\Collection
{
  protected $collection_key = 'appliedItems';
  protected $applicableItemsType = OrderPromotionItem::class;
  protected $applicableItemsDataType = 'array';
  protected $appliedItemsType = OrderPromotionItem::class;
  protected $appliedItemsDataType = 'array';
  
  public $endTime;
  
  public $funder;
  
  public $merchantPromotionId;
  protected $priceValueType = Price::class;
  protected $priceValueDataType = '';
  
  public $shortTitle;
  
  public $startTime;
  
  public $subtype;
  protected $taxValueType = Price::class;
  protected $taxValueDataType = '';
  
  public $title;
  
  public $type;

  
  public function setApplicableItems($applicableItems)
  {
    $this->applicableItems = $applicableItems;
  }
  
  public function getApplicableItems()
  {
    return $this->applicableItems;
  }
  
  public function setAppliedItems($appliedItems)
  {
    $this->appliedItems = $appliedItems;
  }
  
  public function getAppliedItems()
  {
    return $this->appliedItems;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFunder($funder)
  {
    $this->funder = $funder;
  }
  
  public function getFunder()
  {
    return $this->funder;
  }
  
  public function setMerchantPromotionId($merchantPromotionId)
  {
    $this->merchantPromotionId = $merchantPromotionId;
  }
  
  public function getMerchantPromotionId()
  {
    return $this->merchantPromotionId;
  }
  
  public function setPriceValue(Price $priceValue)
  {
    $this->priceValue = $priceValue;
  }
  
  public function getPriceValue()
  {
    return $this->priceValue;
  }
  
  public function setShortTitle($shortTitle)
  {
    $this->shortTitle = $shortTitle;
  }
  
  public function getShortTitle()
  {
    return $this->shortTitle;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSubtype($subtype)
  {
    $this->subtype = $subtype;
  }
  
  public function getSubtype()
  {
    return $this->subtype;
  }
  
  public function setTaxValue(Price $taxValue)
  {
    $this->taxValue = $taxValue;
  }
  
  public function getTaxValue()
  {
    return $this->taxValue;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(OrderPromotion::class, 'Google_Service_ShoppingContent_OrderPromotion');
