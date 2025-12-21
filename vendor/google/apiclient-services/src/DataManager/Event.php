<?php


namespace Google\Service\DataManager;

class Event extends \Google\Collection
{
  
  public const EVENT_SOURCE_EVENT_SOURCE_UNSPECIFIED = 'EVENT_SOURCE_UNSPECIFIED';
  
  public const EVENT_SOURCE_WEB = 'WEB';
  
  public const EVENT_SOURCE_APP = 'APP';
  
  public const EVENT_SOURCE_IN_STORE = 'IN_STORE';
  
  public const EVENT_SOURCE_PHONE = 'PHONE';
  
  public const EVENT_SOURCE_OTHER = 'OTHER';
  protected $collection_key = 'experimentalFields';
  protected $adIdentifiersType = AdIdentifiers::class;
  protected $adIdentifiersDataType = '';
  protected $additionalEventParametersType = EventParameter::class;
  protected $additionalEventParametersDataType = 'array';
  protected $cartDataType = CartData::class;
  protected $cartDataDataType = '';
  
  public $clientId;
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  
  public $conversionValue;
  
  public $currency;
  protected $customVariablesType = CustomVariable::class;
  protected $customVariablesDataType = 'array';
  
  public $destinationReferences;
  protected $eventDeviceInfoType = DeviceInfo::class;
  protected $eventDeviceInfoDataType = '';
  
  public $eventName;
  
  public $eventSource;
  
  public $eventTimestamp;
  protected $experimentalFieldsType = ExperimentalField::class;
  protected $experimentalFieldsDataType = 'array';
  
  public $lastUpdatedTimestamp;
  
  public $transactionId;
  protected $userDataType = UserData::class;
  protected $userDataDataType = '';
  
  public $userId;
  protected $userPropertiesType = UserProperties::class;
  protected $userPropertiesDataType = '';

  
  public function setAdIdentifiers(AdIdentifiers $adIdentifiers)
  {
    $this->adIdentifiers = $adIdentifiers;
  }
  
  public function getAdIdentifiers()
  {
    return $this->adIdentifiers;
  }
  
  public function setAdditionalEventParameters($additionalEventParameters)
  {
    $this->additionalEventParameters = $additionalEventParameters;
  }
  
  public function getAdditionalEventParameters()
  {
    return $this->additionalEventParameters;
  }
  
  public function setCartData(CartData $cartData)
  {
    $this->cartData = $cartData;
  }
  
  public function getCartData()
  {
    return $this->cartData;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  public function setConversionValue($conversionValue)
  {
    $this->conversionValue = $conversionValue;
  }
  public function getConversionValue()
  {
    return $this->conversionValue;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setCustomVariables($customVariables)
  {
    $this->customVariables = $customVariables;
  }
  
  public function getCustomVariables()
  {
    return $this->customVariables;
  }
  
  public function setDestinationReferences($destinationReferences)
  {
    $this->destinationReferences = $destinationReferences;
  }
  
  public function getDestinationReferences()
  {
    return $this->destinationReferences;
  }
  
  public function setEventDeviceInfo(DeviceInfo $eventDeviceInfo)
  {
    $this->eventDeviceInfo = $eventDeviceInfo;
  }
  
  public function getEventDeviceInfo()
  {
    return $this->eventDeviceInfo;
  }
  
  public function setEventName($eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setEventSource($eventSource)
  {
    $this->eventSource = $eventSource;
  }
  
  public function getEventSource()
  {
    return $this->eventSource;
  }
  
  public function setEventTimestamp($eventTimestamp)
  {
    $this->eventTimestamp = $eventTimestamp;
  }
  
  public function getEventTimestamp()
  {
    return $this->eventTimestamp;
  }
  
  public function setExperimentalFields($experimentalFields)
  {
    $this->experimentalFields = $experimentalFields;
  }
  
  public function getExperimentalFields()
  {
    return $this->experimentalFields;
  }
  
  public function setLastUpdatedTimestamp($lastUpdatedTimestamp)
  {
    $this->lastUpdatedTimestamp = $lastUpdatedTimestamp;
  }
  
  public function getLastUpdatedTimestamp()
  {
    return $this->lastUpdatedTimestamp;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
  
  public function setUserData(UserData $userData)
  {
    $this->userData = $userData;
  }
  
  public function getUserData()
  {
    return $this->userData;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
  
  public function setUserProperties(UserProperties $userProperties)
  {
    $this->userProperties = $userProperties;
  }
  
  public function getUserProperties()
  {
    return $this->userProperties;
  }
}


class_alias(Event::class, 'Google_Service_DataManager_Event');
