<?php


namespace Google\Service\Walletobjects;

class TicketCost extends \Google\Model
{
  protected $discountMessageType = LocalizedString::class;
  protected $discountMessageDataType = '';
  protected $faceValueType = Money::class;
  protected $faceValueDataType = '';
  protected $purchasePriceType = Money::class;
  protected $purchasePriceDataType = '';

  
  public function setDiscountMessage(LocalizedString $discountMessage)
  {
    $this->discountMessage = $discountMessage;
  }
  
  public function getDiscountMessage()
  {
    return $this->discountMessage;
  }
  
  public function setFaceValue(Money $faceValue)
  {
    $this->faceValue = $faceValue;
  }
  
  public function getFaceValue()
  {
    return $this->faceValue;
  }
  
  public function setPurchasePrice(Money $purchasePrice)
  {
    $this->purchasePrice = $purchasePrice;
  }
  
  public function getPurchasePrice()
  {
    return $this->purchasePrice;
  }
}


class_alias(TicketCost::class, 'Google_Service_Walletobjects_TicketCost');
