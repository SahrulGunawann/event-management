<?php


namespace Google\Service\MyBusinessLodging;

class Services extends \Google\Collection
{
  
  public const BAGGAGE_STORAGE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BAGGAGE_STORAGE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BAGGAGE_STORAGE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BAGGAGE_STORAGE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CONCIERGE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CONCIERGE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CONCIERGE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CONCIERGE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CONVENIENCE_STORE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CONVENIENCE_STORE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CONVENIENCE_STORE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CONVENIENCE_STORE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CURRENCY_EXCHANGE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CURRENCY_EXCHANGE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CURRENCY_EXCHANGE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CURRENCY_EXCHANGE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ELEVATOR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ELEVATOR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ELEVATOR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ELEVATOR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FRONT_DESK_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FRONT_DESK_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FRONT_DESK_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FRONT_DESK_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FULL_SERVICE_LAUNDRY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FULL_SERVICE_LAUNDRY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FULL_SERVICE_LAUNDRY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FULL_SERVICE_LAUNDRY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const GIFT_SHOP_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const GIFT_SHOP_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const GIFT_SHOP_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const GIFT_SHOP_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SELF_SERVICE_LAUNDRY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SELF_SERVICE_LAUNDRY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SELF_SERVICE_LAUNDRY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SELF_SERVICE_LAUNDRY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SOCIAL_HOUR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SOCIAL_HOUR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SOCIAL_HOUR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SOCIAL_HOUR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TWENTY_FOUR_HOUR_FRONT_DESK_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TWENTY_FOUR_HOUR_FRONT_DESK_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TWENTY_FOUR_HOUR_FRONT_DESK_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TWENTY_FOUR_HOUR_FRONT_DESK_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WAKE_UP_CALLS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WAKE_UP_CALLS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WAKE_UP_CALLS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WAKE_UP_CALLS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  protected $collection_key = 'languagesSpoken';
  
  public $baggageStorage;
  
  public $baggageStorageException;
  
  public $concierge;
  
  public $conciergeException;
  
  public $convenienceStore;
  
  public $convenienceStoreException;
  
  public $currencyExchange;
  
  public $currencyExchangeException;
  
  public $elevator;
  
  public $elevatorException;
  
  public $frontDesk;
  
  public $frontDeskException;
  
  public $fullServiceLaundry;
  
  public $fullServiceLaundryException;
  
  public $giftShop;
  
  public $giftShopException;
  protected $languagesSpokenType = LanguageSpoken::class;
  protected $languagesSpokenDataType = 'array';
  
  public $selfServiceLaundry;
  
  public $selfServiceLaundryException;
  
  public $socialHour;
  
  public $socialHourException;
  
  public $twentyFourHourFrontDesk;
  
  public $twentyFourHourFrontDeskException;
  
  public $wakeUpCalls;
  
  public $wakeUpCallsException;

  
  public function setBaggageStorage($baggageStorage)
  {
    $this->baggageStorage = $baggageStorage;
  }
  
  public function getBaggageStorage()
  {
    return $this->baggageStorage;
  }
  
  public function setBaggageStorageException($baggageStorageException)
  {
    $this->baggageStorageException = $baggageStorageException;
  }
  
  public function getBaggageStorageException()
  {
    return $this->baggageStorageException;
  }
  
  public function setConcierge($concierge)
  {
    $this->concierge = $concierge;
  }
  
  public function getConcierge()
  {
    return $this->concierge;
  }
  
  public function setConciergeException($conciergeException)
  {
    $this->conciergeException = $conciergeException;
  }
  
  public function getConciergeException()
  {
    return $this->conciergeException;
  }
  
  public function setConvenienceStore($convenienceStore)
  {
    $this->convenienceStore = $convenienceStore;
  }
  
  public function getConvenienceStore()
  {
    return $this->convenienceStore;
  }
  
  public function setConvenienceStoreException($convenienceStoreException)
  {
    $this->convenienceStoreException = $convenienceStoreException;
  }
  
  public function getConvenienceStoreException()
  {
    return $this->convenienceStoreException;
  }
  
  public function setCurrencyExchange($currencyExchange)
  {
    $this->currencyExchange = $currencyExchange;
  }
  
  public function getCurrencyExchange()
  {
    return $this->currencyExchange;
  }
  
  public function setCurrencyExchangeException($currencyExchangeException)
  {
    $this->currencyExchangeException = $currencyExchangeException;
  }
  
  public function getCurrencyExchangeException()
  {
    return $this->currencyExchangeException;
  }
  
  public function setElevator($elevator)
  {
    $this->elevator = $elevator;
  }
  
  public function getElevator()
  {
    return $this->elevator;
  }
  
  public function setElevatorException($elevatorException)
  {
    $this->elevatorException = $elevatorException;
  }
  
  public function getElevatorException()
  {
    return $this->elevatorException;
  }
  
  public function setFrontDesk($frontDesk)
  {
    $this->frontDesk = $frontDesk;
  }
  
  public function getFrontDesk()
  {
    return $this->frontDesk;
  }
  
  public function setFrontDeskException($frontDeskException)
  {
    $this->frontDeskException = $frontDeskException;
  }
  
  public function getFrontDeskException()
  {
    return $this->frontDeskException;
  }
  
  public function setFullServiceLaundry($fullServiceLaundry)
  {
    $this->fullServiceLaundry = $fullServiceLaundry;
  }
  
  public function getFullServiceLaundry()
  {
    return $this->fullServiceLaundry;
  }
  
  public function setFullServiceLaundryException($fullServiceLaundryException)
  {
    $this->fullServiceLaundryException = $fullServiceLaundryException;
  }
  
  public function getFullServiceLaundryException()
  {
    return $this->fullServiceLaundryException;
  }
  
  public function setGiftShop($giftShop)
  {
    $this->giftShop = $giftShop;
  }
  
  public function getGiftShop()
  {
    return $this->giftShop;
  }
  
  public function setGiftShopException($giftShopException)
  {
    $this->giftShopException = $giftShopException;
  }
  
  public function getGiftShopException()
  {
    return $this->giftShopException;
  }
  
  public function setLanguagesSpoken($languagesSpoken)
  {
    $this->languagesSpoken = $languagesSpoken;
  }
  
  public function getLanguagesSpoken()
  {
    return $this->languagesSpoken;
  }
  
  public function setSelfServiceLaundry($selfServiceLaundry)
  {
    $this->selfServiceLaundry = $selfServiceLaundry;
  }
  
  public function getSelfServiceLaundry()
  {
    return $this->selfServiceLaundry;
  }
  
  public function setSelfServiceLaundryException($selfServiceLaundryException)
  {
    $this->selfServiceLaundryException = $selfServiceLaundryException;
  }
  
  public function getSelfServiceLaundryException()
  {
    return $this->selfServiceLaundryException;
  }
  
  public function setSocialHour($socialHour)
  {
    $this->socialHour = $socialHour;
  }
  
  public function getSocialHour()
  {
    return $this->socialHour;
  }
  
  public function setSocialHourException($socialHourException)
  {
    $this->socialHourException = $socialHourException;
  }
  
  public function getSocialHourException()
  {
    return $this->socialHourException;
  }
  
  public function setTwentyFourHourFrontDesk($twentyFourHourFrontDesk)
  {
    $this->twentyFourHourFrontDesk = $twentyFourHourFrontDesk;
  }
  
  public function getTwentyFourHourFrontDesk()
  {
    return $this->twentyFourHourFrontDesk;
  }
  
  public function setTwentyFourHourFrontDeskException($twentyFourHourFrontDeskException)
  {
    $this->twentyFourHourFrontDeskException = $twentyFourHourFrontDeskException;
  }
  
  public function getTwentyFourHourFrontDeskException()
  {
    return $this->twentyFourHourFrontDeskException;
  }
  
  public function setWakeUpCalls($wakeUpCalls)
  {
    $this->wakeUpCalls = $wakeUpCalls;
  }
  
  public function getWakeUpCalls()
  {
    return $this->wakeUpCalls;
  }
  
  public function setWakeUpCallsException($wakeUpCallsException)
  {
    $this->wakeUpCallsException = $wakeUpCallsException;
  }
  
  public function getWakeUpCallsException()
  {
    return $this->wakeUpCallsException;
  }
}


class_alias(Services::class, 'Google_Service_MyBusinessLodging_Services');
