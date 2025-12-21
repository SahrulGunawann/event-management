<?php


namespace Google\Service\AndroidPublisher;

class ProductLineItem extends \Google\Model
{
  
  public $productId;
  protected $productOfferDetailsType = ProductOfferDetails::class;
  protected $productOfferDetailsDataType = '';

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductOfferDetails(ProductOfferDetails $productOfferDetails)
  {
    $this->productOfferDetails = $productOfferDetails;
  }
  
  public function getProductOfferDetails()
  {
    return $this->productOfferDetails;
  }
}


class_alias(ProductLineItem::class, 'Google_Service_AndroidPublisher_ProductLineItem');
