<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemProduct extends \Google\Collection
{
  protected $collection_key = 'variantAttributes';
  
  public $brand;
  
  public $condition;
  
  public $contentLanguage;
  protected $feesType = OrderLineItemProductFee::class;
  protected $feesDataType = 'array';
  
  public $gtin;
  
  public $id;
  
  public $imageLink;
  
  public $itemGroupId;
  
  public $mpn;
  
  public $offerId;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $shownImage;
  
  public $targetCountry;
  
  public $title;
  protected $variantAttributesType = OrderLineItemProductVariantAttribute::class;
  protected $variantAttributesDataType = 'array';

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setFees($fees)
  {
    $this->fees = $fees;
  }
  
  public function getFees()
  {
    return $this->fees;
  }
  
  public function setGtin($gtin)
  {
    $this->gtin = $gtin;
  }
  
  public function getGtin()
  {
    return $this->gtin;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImageLink($imageLink)
  {
    $this->imageLink = $imageLink;
  }
  
  public function getImageLink()
  {
    return $this->imageLink;
  }
  
  public function setItemGroupId($itemGroupId)
  {
    $this->itemGroupId = $itemGroupId;
  }
  
  public function getItemGroupId()
  {
    return $this->itemGroupId;
  }
  
  public function setMpn($mpn)
  {
    $this->mpn = $mpn;
  }
  
  public function getMpn()
  {
    return $this->mpn;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setShownImage($shownImage)
  {
    $this->shownImage = $shownImage;
  }
  
  public function getShownImage()
  {
    return $this->shownImage;
  }
  
  public function setTargetCountry($targetCountry)
  {
    $this->targetCountry = $targetCountry;
  }
  
  public function getTargetCountry()
  {
    return $this->targetCountry;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVariantAttributes($variantAttributes)
  {
    $this->variantAttributes = $variantAttributes;
  }
  
  public function getVariantAttributes()
  {
    return $this->variantAttributes;
  }
}


class_alias(OrderLineItemProduct::class, 'Google_Service_ShoppingContent_OrderLineItemProduct');
