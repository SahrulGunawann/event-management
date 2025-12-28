<?php


namespace Google\Service\AndroidPublisher;

class GetOneTimeProductOfferRequest extends \Google\Model
{
  
  public $offerId;
  
  public $packageName;
  
  public $productId;
  
  public $purchaseOptionId;

  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setPurchaseOptionId($purchaseOptionId)
  {
    $this->purchaseOptionId = $purchaseOptionId;
  }
  
  public function getPurchaseOptionId()
  {
    return $this->purchaseOptionId;
  }
}


class_alias(GetOneTimeProductOfferRequest::class, 'Google_Service_AndroidPublisher_GetOneTimeProductOfferRequest');
