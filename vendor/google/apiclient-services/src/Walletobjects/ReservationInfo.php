<?php


namespace Google\Service\Walletobjects;

class ReservationInfo extends \Google\Model
{
  
  public $confirmationCode;
  
  public $eticketNumber;
  protected $frequentFlyerInfoType = FrequentFlyerInfo::class;
  protected $frequentFlyerInfoDataType = '';
  
  public $kind;

  
  public function setConfirmationCode($confirmationCode)
  {
    $this->confirmationCode = $confirmationCode;
  }
  
  public function getConfirmationCode()
  {
    return $this->confirmationCode;
  }
  
  public function setEticketNumber($eticketNumber)
  {
    $this->eticketNumber = $eticketNumber;
  }
  
  public function getEticketNumber()
  {
    return $this->eticketNumber;
  }
  
  public function setFrequentFlyerInfo(FrequentFlyerInfo $frequentFlyerInfo)
  {
    $this->frequentFlyerInfo = $frequentFlyerInfo;
  }
  
  public function getFrequentFlyerInfo()
  {
    return $this->frequentFlyerInfo;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ReservationInfo::class, 'Google_Service_Walletobjects_ReservationInfo');
