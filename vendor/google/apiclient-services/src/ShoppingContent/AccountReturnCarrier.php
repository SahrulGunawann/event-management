<?php


namespace Google\Service\ShoppingContent;

class AccountReturnCarrier extends \Google\Model
{
  
  public const CARRIER_CODE_CARRIER_CODE_UNSPECIFIED = 'CARRIER_CODE_UNSPECIFIED';
  
  public const CARRIER_CODE_FEDEX = 'FEDEX';
  
  public const CARRIER_CODE_UPS = 'UPS';
  
  public $carrierAccountId;
  
  public $carrierAccountName;
  
  public $carrierAccountNumber;
  
  public $carrierCode;

  
  public function setCarrierAccountId($carrierAccountId)
  {
    $this->carrierAccountId = $carrierAccountId;
  }
  
  public function getCarrierAccountId()
  {
    return $this->carrierAccountId;
  }
  
  public function setCarrierAccountName($carrierAccountName)
  {
    $this->carrierAccountName = $carrierAccountName;
  }
  
  public function getCarrierAccountName()
  {
    return $this->carrierAccountName;
  }
  
  public function setCarrierAccountNumber($carrierAccountNumber)
  {
    $this->carrierAccountNumber = $carrierAccountNumber;
  }
  
  public function getCarrierAccountNumber()
  {
    return $this->carrierAccountNumber;
  }
  
  public function setCarrierCode($carrierCode)
  {
    $this->carrierCode = $carrierCode;
  }
  
  public function getCarrierCode()
  {
    return $this->carrierCode;
  }
}


class_alias(AccountReturnCarrier::class, 'Google_Service_ShoppingContent_AccountReturnCarrier');
