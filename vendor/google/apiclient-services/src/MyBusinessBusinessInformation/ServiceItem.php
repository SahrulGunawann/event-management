<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ServiceItem extends \Google\Model
{
  protected $freeFormServiceItemType = FreeFormServiceItem::class;
  protected $freeFormServiceItemDataType = '';
  protected $priceType = Money::class;
  protected $priceDataType = '';
  protected $structuredServiceItemType = StructuredServiceItem::class;
  protected $structuredServiceItemDataType = '';

  
  public function setFreeFormServiceItem(FreeFormServiceItem $freeFormServiceItem)
  {
    $this->freeFormServiceItem = $freeFormServiceItem;
  }
  
  public function getFreeFormServiceItem()
  {
    return $this->freeFormServiceItem;
  }
  
  public function setPrice(Money $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setStructuredServiceItem(StructuredServiceItem $structuredServiceItem)
  {
    $this->structuredServiceItem = $structuredServiceItem;
  }
  
  public function getStructuredServiceItem()
  {
    return $this->structuredServiceItem;
  }
}


class_alias(ServiceItem::class, 'Google_Service_MyBusinessBusinessInformation_ServiceItem');
