<?php


namespace Google\Service\Dfareporting;

class Conversion extends \Google\Collection
{
  
  public const AD_USER_DATA_CONSENT_GRANTED = 'GRANTED';
  
  public const AD_USER_DATA_CONSENT_DENIED = 'DENIED';
  protected $collection_key = 'userIdentifiers';
  
  public $adUserDataConsent;
  protected $cartDataType = CartData::class;
  protected $cartDataDataType = '';
  
  public $childDirectedTreatment;
  protected $customVariablesType = CustomFloodlightVariable::class;
  protected $customVariablesDataType = 'array';
  
  public $dclid;
  
  public $encryptedUserId;
  
  public $encryptedUserIdCandidates;
  
  public $floodlightActivityId;
  
  public $floodlightConfigurationId;
  
  public $gclid;
  
  public $impressionId;
  
  public $kind;
  
  public $limitAdTracking;
  
  public $matchId;
  
  public $mobileDeviceId;
  
  public $nonPersonalizedAd;
  
  public $ordinal;
  
  public $quantity;
  
  public $sessionAttributesEncoded;
  
  public $timestampMicros;
  
  public $treatmentForUnderage;
  protected $userIdentifiersType = UserIdentifier::class;
  protected $userIdentifiersDataType = 'array';
  
  public $value;

  
  public function setAdUserDataConsent($adUserDataConsent)
  {
    $this->adUserDataConsent = $adUserDataConsent;
  }
  
  public function getAdUserDataConsent()
  {
    return $this->adUserDataConsent;
  }
  
  public function setCartData(CartData $cartData)
  {
    $this->cartData = $cartData;
  }
  
  public function getCartData()
  {
    return $this->cartData;
  }
  
  public function setChildDirectedTreatment($childDirectedTreatment)
  {
    $this->childDirectedTreatment = $childDirectedTreatment;
  }
  
  public function getChildDirectedTreatment()
  {
    return $this->childDirectedTreatment;
  }
  
  public function setCustomVariables($customVariables)
  {
    $this->customVariables = $customVariables;
  }
  
  public function getCustomVariables()
  {
    return $this->customVariables;
  }
  
  public function setDclid($dclid)
  {
    $this->dclid = $dclid;
  }
  
  public function getDclid()
  {
    return $this->dclid;
  }
  
  public function setEncryptedUserId($encryptedUserId)
  {
    $this->encryptedUserId = $encryptedUserId;
  }
  
  public function getEncryptedUserId()
  {
    return $this->encryptedUserId;
  }
  
  public function setEncryptedUserIdCandidates($encryptedUserIdCandidates)
  {
    $this->encryptedUserIdCandidates = $encryptedUserIdCandidates;
  }
  
  public function getEncryptedUserIdCandidates()
  {
    return $this->encryptedUserIdCandidates;
  }
  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setFloodlightConfigurationId($floodlightConfigurationId)
  {
    $this->floodlightConfigurationId = $floodlightConfigurationId;
  }
  
  public function getFloodlightConfigurationId()
  {
    return $this->floodlightConfigurationId;
  }
  
  public function setGclid($gclid)
  {
    $this->gclid = $gclid;
  }
  
  public function getGclid()
  {
    return $this->gclid;
  }
  
  public function setImpressionId($impressionId)
  {
    $this->impressionId = $impressionId;
  }
  
  public function getImpressionId()
  {
    return $this->impressionId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLimitAdTracking($limitAdTracking)
  {
    $this->limitAdTracking = $limitAdTracking;
  }
  
  public function getLimitAdTracking()
  {
    return $this->limitAdTracking;
  }
  
  public function setMatchId($matchId)
  {
    $this->matchId = $matchId;
  }
  
  public function getMatchId()
  {
    return $this->matchId;
  }
  
  public function setMobileDeviceId($mobileDeviceId)
  {
    $this->mobileDeviceId = $mobileDeviceId;
  }
  
  public function getMobileDeviceId()
  {
    return $this->mobileDeviceId;
  }
  
  public function setNonPersonalizedAd($nonPersonalizedAd)
  {
    $this->nonPersonalizedAd = $nonPersonalizedAd;
  }
  
  public function getNonPersonalizedAd()
  {
    return $this->nonPersonalizedAd;
  }
  
  public function setOrdinal($ordinal)
  {
    $this->ordinal = $ordinal;
  }
  
  public function getOrdinal()
  {
    return $this->ordinal;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setSessionAttributesEncoded($sessionAttributesEncoded)
  {
    $this->sessionAttributesEncoded = $sessionAttributesEncoded;
  }
  
  public function getSessionAttributesEncoded()
  {
    return $this->sessionAttributesEncoded;
  }
  
  public function setTimestampMicros($timestampMicros)
  {
    $this->timestampMicros = $timestampMicros;
  }
  
  public function getTimestampMicros()
  {
    return $this->timestampMicros;
  }
  
  public function setTreatmentForUnderage($treatmentForUnderage)
  {
    $this->treatmentForUnderage = $treatmentForUnderage;
  }
  
  public function getTreatmentForUnderage()
  {
    return $this->treatmentForUnderage;
  }
  
  public function setUserIdentifiers($userIdentifiers)
  {
    $this->userIdentifiers = $userIdentifiers;
  }
  
  public function getUserIdentifiers()
  {
    return $this->userIdentifiers;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Conversion::class, 'Google_Service_Dfareporting_Conversion');
