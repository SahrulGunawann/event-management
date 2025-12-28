<?php


namespace Google\Service\AndroidPublisher;

class OneTimePurchaseDetails extends \Google\Model
{
  
  public $offerId;
  protected $preorderDetailsType = PreorderDetails::class;
  protected $preorderDetailsDataType = '';
  
  public $purchaseOptionId;
  
  public $quantity;
  protected $rentalDetailsType = RentalDetails::class;
  protected $rentalDetailsDataType = '';

  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setPreorderDetails(PreorderDetails $preorderDetails)
  {
    $this->preorderDetails = $preorderDetails;
  }
  
  public function getPreorderDetails()
  {
    return $this->preorderDetails;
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
  
  public function setRentalDetails(RentalDetails $rentalDetails)
  {
    $this->rentalDetails = $rentalDetails;
  }
  
  public function getRentalDetails()
  {
    return $this->rentalDetails;
  }
}


class_alias(OneTimePurchaseDetails::class, 'Google_Service_AndroidPublisher_OneTimePurchaseDetails');
