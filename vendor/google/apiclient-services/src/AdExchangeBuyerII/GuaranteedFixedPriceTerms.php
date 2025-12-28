<?php


namespace Google\Service\AdExchangeBuyerII;

class GuaranteedFixedPriceTerms extends \Google\Collection
{
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_UNSPECIFIED = 'RESERVATION_TYPE_UNSPECIFIED';
  
  public const RESERVATION_TYPE_STANDARD = 'STANDARD';
  
  public const RESERVATION_TYPE_SPONSORSHIP = 'SPONSORSHIP';
  protected $collection_key = 'fixedPrices';
  protected $fixedPricesType = PricePerBuyer::class;
  protected $fixedPricesDataType = 'array';
  
  public $guaranteedImpressions;
  
  public $guaranteedLooks;
  
  public $impressionCap;
  
  public $minimumDailyLooks;
  
  public $percentShareOfVoice;
  
  public $reservationType;

  
  public function setFixedPrices($fixedPrices)
  {
    $this->fixedPrices = $fixedPrices;
  }
  
  public function getFixedPrices()
  {
    return $this->fixedPrices;
  }
  
  public function setGuaranteedImpressions($guaranteedImpressions)
  {
    $this->guaranteedImpressions = $guaranteedImpressions;
  }
  
  public function getGuaranteedImpressions()
  {
    return $this->guaranteedImpressions;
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


class_alias(GuaranteedFixedPriceTerms::class, 'Google_Service_AdExchangeBuyerII_GuaranteedFixedPriceTerms');
