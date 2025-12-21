<?php


namespace Google\Service\AndroidPublisher;

class ProductOfferDetails extends \Google\Collection
{
  
  public const CONSUMPTION_STATE_CONSUMPTION_STATE_UNSPECIFIED = 'CONSUMPTION_STATE_UNSPECIFIED';
  
  public const CONSUMPTION_STATE_CONSUMPTION_STATE_YET_TO_BE_CONSUMED = 'CONSUMPTION_STATE_YET_TO_BE_CONSUMED';
  
  public const CONSUMPTION_STATE_CONSUMPTION_STATE_CONSUMED = 'CONSUMPTION_STATE_CONSUMED';
  protected $collection_key = 'offerTags';
  
  public $consumptionState;
  
  public $offerId;
  
  public $offerTags;
  
  public $offerToken;
  protected $preorderOfferDetailsType = PreorderOfferDetails::class;
  protected $preorderOfferDetailsDataType = '';
  
  public $purchaseOptionId;
  
  public $quantity;
  
  public $refundableQuantity;
  protected $rentOfferDetailsType = RentOfferDetails::class;
  protected $rentOfferDetailsDataType = '';

  
  public function setConsumptionState($consumptionState)
  {
    $this->consumptionState = $consumptionState;
  }
  
  public function getConsumptionState()
  {
    return $this->consumptionState;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setOfferTags($offerTags)
  {
    $this->offerTags = $offerTags;
  }
  
  public function getOfferTags()
  {
    return $this->offerTags;
  }
  
  public function setOfferToken($offerToken)
  {
    $this->offerToken = $offerToken;
  }
  
  public function getOfferToken()
  {
    return $this->offerToken;
  }
  
  public function setPreorderOfferDetails(PreorderOfferDetails $preorderOfferDetails)
  {
    $this->preorderOfferDetails = $preorderOfferDetails;
  }
  
  public function getPreorderOfferDetails()
  {
    return $this->preorderOfferDetails;
  }
  
  public function setPurchaseOptionId($purchaseOptionId)
  {
    $this->purchaseOptionId = $purchaseOptionId;
  }
  
  public function getPurchaseOptionId()
  {
    return $this->purchaseOptionId;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setRefundableQuantity($refundableQuantity)
  {
    $this->refundableQuantity = $refundableQuantity;
  }
  
  public function getRefundableQuantity()
  {
    return $this->refundableQuantity;
  }
  
  public function setRentOfferDetails(RentOfferDetails $rentOfferDetails)
  {
    $this->rentOfferDetails = $rentOfferDetails;
  }
  
  public function getRentOfferDetails()
  {
    return $this->rentOfferDetails;
  }
}


class_alias(ProductOfferDetails::class, 'Google_Service_AndroidPublisher_ProductOfferDetails');
