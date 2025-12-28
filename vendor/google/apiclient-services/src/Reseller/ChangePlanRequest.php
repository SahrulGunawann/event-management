<?php


namespace Google\Service\Reseller;

class ChangePlanRequest extends \Google\Model
{
  
  public $dealCode;
  
  public $kind;
  
  public $planName;
  
  public $purchaseOrderId;
  protected $seatsType = Seats::class;
  protected $seatsDataType = '';

  
  public function setDealCode($dealCode)
  {
    $this->dealCode = $dealCode;
  }
  
  public function getDealCode()
  {
    return $this->dealCode;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPlanName($planName)
  {
    $this->planName = $planName;
  }
  
  public function getPlanName()
  {
    return $this->planName;
  }
  
  public function setPurchaseOrderId($purchaseOrderId)
  {
    $this->purchaseOrderId = $purchaseOrderId;
  }
  
  public function getPurchaseOrderId()
  {
    return $this->purchaseOrderId;
  }
  
  public function setSeats(Seats $seats)
  {
    $this->seats = $seats;
  }
  
  public function getSeats()
  {
    return $this->seats;
  }
}


class_alias(ChangePlanRequest::class, 'Google_Service_Reseller_ChangePlanRequest');
