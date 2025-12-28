<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ProgrammaticGuaranteedTerms extends \Google\Model
{
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_UNSPECIFIED = 'RESERVATION_TYPE_UNSPECIFIED';
  
  public const RESERVATION_TYPE_STANDARD = 'STANDARD';
  
  public const RESERVATION_TYPE_SPONSORSHIP = 'SPONSORSHIP';
  protected $fixedPriceType = Price::class;
  protected $fixedPriceDataType = '';
  
  public $guaranteedLooks;
  
  public $impressionCap;
  
  public $minimumDailyLooks;
  
  public $percentShareOfVoice;
  
  public $reservationType;

  
  public function setFixedPrice(Price $fixedPrice)
  {
    $this->fixedPrice = $fixedPrice;
  }
  
  public function getFixedPrice()
  {
    return $this->fixedPrice;
  }
  
  public function setGuaranteedLooks($guaranteedLooks)
  {
    $this->guaranteedLooks = $guaranteedLooks;
  }
  
  public function getGuaranteedLooks()
  {
    return $this->guaranteedLooks;
  }
  
  public function setImpressionCap($impressionCap)
  {
    $this->impressionCap = $impressionCap;
  }
  
  public function getImpressionCap()
  {
    return $this->impressionCap;
  }
  
  public function setMinimumDailyLooks($minimumDailyLooks)
  {
    $this->minimumDailyLooks = $minimumDailyLooks;
  }
  
  public function getMinimumDailyLooks()
  {
    return $this->minimumDailyLooks;
  }
  
  public function setPercentShareOfVoice($percentShareOfVoice)
  {
    $this->percentShareOfVoice = $percentShareOfVoice;
  }
  
  public function getPercentShareOfVoice()
  {
    return $this->percentShareOfVoice;
  }
  
  public function setReservationType($reservationType)
  {
    $this->reservationType = $reservationType;
  }
  
  public function getReservationType()
  {
    return $this->reservationType;
  }
}


class_alias(ProgrammaticGuaranteedTerms::class, 'Google_Service_AuthorizedBuyersMarketplace_ProgrammaticGuaranteedTerms');
