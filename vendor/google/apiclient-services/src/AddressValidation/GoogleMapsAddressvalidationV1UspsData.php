<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1UspsData extends \Google\Model
{
  
  public $abbreviatedCity;
  
  public $addressRecordType;
  
  public $carrierRoute;
  
  public $carrierRouteIndicator;
  
  public $cassProcessed;
  
  public $county;
  
  public $defaultAddress;
  
  public $deliveryPointCheckDigit;
  
  public $deliveryPointCode;
  
  public $dpvCmra;
  
  public $dpvConfirmation;
  
  public $dpvDoorNotAccessible;
  
  public $dpvDrop;
  
  public $dpvEnhancedDeliveryCode;
  
  public $dpvFootnote;
  
  public $dpvNoSecureLocation;
  
  public $dpvNoStat;
  
  public $dpvNoStatReasonCode;
  
  public $dpvNonDeliveryDays;
  
  public $dpvNonDeliveryDaysValues;
  
  public $dpvPbsa;
  
  public $dpvThrowback;
  
  public $dpvVacant;
  
  public $elotFlag;
  
  public $elotNumber;
  
  public $errorMessage;
  
  public $ewsNoMatch;
  
  public $fipsCountyCode;
  
  public $lacsLinkIndicator;
  
  public $lacsLinkReturnCode;
  
  public $pmbDesignator;
  
  public $pmbNumber;
  
  public $poBoxOnlyPostalCode;
  
  public $postOfficeCity;
  
  public $postOfficeState;
  protected $standardizedAddressType = GoogleMapsAddressvalidationV1UspsAddress::class;
  protected $standardizedAddressDataType = '';
  
  public $suitelinkFootnote;

  
  public function setAbbreviatedCity($abbreviatedCity)
  {
    $this->abbreviatedCity = $abbreviatedCity;
  }
  
  public function getAbbreviatedCity()
  {
    return $this->abbreviatedCity;
  }
  
  public function setAddressRecordType($addressRecordType)
  {
    $this->addressRecordType = $addressRecordType;
  }
  
  public function getAddressRecordType()
  {
    return $this->addressRecordType;
  }
  
  public function setCarrierRoute($carrierRoute)
  {
    $this->carrierRoute = $carrierRoute;
  }
  
  public function getCarrierRoute()
  {
    return $this->carrierRoute;
  }
  
  public function setCarrierRouteIndicator($carrierRouteIndicator)
  {
    $this->carrierRouteIndicator = $carrierRouteIndicator;
  }
  
  public function getCarrierRouteIndicator()
  {
    return $this->carrierRouteIndicator;
  }
  
  public function setCassProcessed($cassProcessed)
  {
    $this->cassProcessed = $cassProcessed;
  }
  
  public function getCassProcessed()
  {
    return $this->cassProcessed;
  }
  
  public function setCounty($county)
  {
    $this->county = $county;
  }
  
  public function getCounty()
  {
    return $this->county;
  }
  
  public function setDefaultAddress($defaultAddress)
  {
    $this->defaultAddress = $defaultAddress;
  }
  
  public function getDefaultAddress()
  {
    return $this->defaultAddress;
  }
  
  public function setDeliveryPointCheckDigit($deliveryPointCheckDigit)
  {
    $this->deliveryPointCheckDigit = $deliveryPointCheckDigit;
  }
  
  public function getDeliveryPointCheckDigit()
  {
    return $this->deliveryPointCheckDigit;
  }
  
  public function setDeliveryPointCode($deliveryPointCode)
  {
    $this->deliveryPointCode = $deliveryPointCode;
  }
  
  public function getDeliveryPointCode()
  {
    return $this->deliveryPointCode;
  }
  
  public function setDpvCmra($dpvCmra)
  {
    $this->dpvCmra = $dpvCmra;
  }
  
  public function getDpvCmra()
  {
    return $this->dpvCmra;
  }
  
  public function setDpvConfirmation($dpvConfirmation)
  {
    $this->dpvConfirmation = $dpvConfirmation;
  }
  
  public function getDpvConfirmation()
  {
    return $this->dpvConfirmation;
  }
  
  public function setDpvDoorNotAccessible($dpvDoorNotAccessible)
  {
    $this->dpvDoorNotAccessible = $dpvDoorNotAccessible;
  }
  
  public function getDpvDoorNotAccessible()
  {
    return $this->dpvDoorNotAccessible;
  }
  
  public function setDpvDrop($dpvDrop)
  {
    $this->dpvDrop = $dpvDrop;
  }
  
  public function getDpvDrop()
  {
    return $this->dpvDrop;
  }
  
  public function setDpvEnhancedDeliveryCode($dpvEnhancedDeliveryCode)
  {
    $this->dpvEnhancedDeliveryCode = $dpvEnhancedDeliveryCode;
  }
  
  public function getDpvEnhancedDeliveryCode()
  {
    return $this->dpvEnhancedDeliveryCode;
  }
  
  public function setDpvFootnote($dpvFootnote)
  {
    $this->dpvFootnote = $dpvFootnote;
  }
  
  public function getDpvFootnote()
  {
    return $this->dpvFootnote;
  }
  
  public function setDpvNoSecureLocation($dpvNoSecureLocation)
  {
    $this->dpvNoSecureLocation = $dpvNoSecureLocation;
  }
  
  public function getDpvNoSecureLocation()
  {
    return $this->dpvNoSecureLocation;
  }
  
  public function setDpvNoStat($dpvNoStat)
  {
    $this->dpvNoStat = $dpvNoStat;
  }
  
  public function getDpvNoStat()
  {
    return $this->dpvNoStat;
  }
  
  public function setDpvNoStatReasonCode($dpvNoStatReasonCode)
  {
    $this->dpvNoStatReasonCode = $dpvNoStatReasonCode;
  }
  
  public function getDpvNoStatReasonCode()
  {
    return $this->dpvNoStatReasonCode;
  }
  
  public function setDpvNonDeliveryDays($dpvNonDeliveryDays)
  {
    $this->dpvNonDeliveryDays = $dpvNonDeliveryDays;
  }
  
  public function getDpvNonDeliveryDays()
  {
    return $this->dpvNonDeliveryDays;
  }
  
  public function setDpvNonDeliveryDaysValues($dpvNonDeliveryDaysValues)
  {
    $this->dpvNonDeliveryDaysValues = $dpvNonDeliveryDaysValues;
  }
  
  public function getDpvNonDeliveryDaysValues()
  {
    return $this->dpvNonDeliveryDaysValues;
  }
  
  public function setDpvPbsa($dpvPbsa)
  {
    $this->dpvPbsa = $dpvPbsa;
  }
  
  public function getDpvPbsa()
  {
    return $this->dpvPbsa;
  }
  
  public function setDpvThrowback($dpvThrowback)
  {
    $this->dpvThrowback = $dpvThrowback;
  }
  
  public function getDpvThrowback()
  {
    return $this->dpvThrowback;
  }
  
  public function setDpvVacant($dpvVacant)
  {
    $this->dpvVacant = $dpvVacant;
  }
  
  public function getDpvVacant()
  {
    return $this->dpvVacant;
  }
  
  public function setElotFlag($elotFlag)
  {
    $this->elotFlag = $elotFlag;
  }
  
  public function getElotFlag()
  {
    return $this->elotFlag;
  }
  
  public function setElotNumber($elotNumber)
  {
    $this->elotNumber = $elotNumber;
  }
  
  public function getElotNumber()
  {
    return $this->elotNumber;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setEwsNoMatch($ewsNoMatch)
  {
    $this->ewsNoMatch = $ewsNoMatch;
  }
  
  public function getEwsNoMatch()
  {
    return $this->ewsNoMatch;
  }
  
  public function setFipsCountyCode($fipsCountyCode)
  {
    $this->fipsCountyCode = $fipsCountyCode;
  }
  
  public function getFipsCountyCode()
  {
    return $this->fipsCountyCode;
  }
  
  public function setLacsLinkIndicator($lacsLinkIndicator)
  {
    $this->lacsLinkIndicator = $lacsLinkIndicator;
  }
  
  public function getLacsLinkIndicator()
  {
    return $this->lacsLinkIndicator;
  }
  
  public function setLacsLinkReturnCode($lacsLinkReturnCode)
  {
    $this->lacsLinkReturnCode = $lacsLinkReturnCode;
  }
  
  public function getLacsLinkReturnCode()
  {
    return $this->lacsLinkReturnCode;
  }
  
  public function setPmbDesignator($pmbDesignator)
  {
    $this->pmbDesignator = $pmbDesignator;
  }
  
  public function getPmbDesignator()
  {
    return $this->pmbDesignator;
  }
  
  public function setPmbNumber($pmbNumber)
  {
    $this->pmbNumber = $pmbNumber;
  }
  
  public function getPmbNumber()
  {
    return $this->pmbNumber;
  }
  
  public function setPoBoxOnlyPostalCode($poBoxOnlyPostalCode)
  {
    $this->poBoxOnlyPostalCode = $poBoxOnlyPostalCode;
  }
  
  public function getPoBoxOnlyPostalCode()
  {
    return $this->poBoxOnlyPostalCode;
  }
  
  public function setPostOfficeCity($postOfficeCity)
  {
    $this->postOfficeCity = $postOfficeCity;
  }
  
  public function getPostOfficeCity()
  {
    return $this->postOfficeCity;
  }
  
  public function setPostOfficeState($postOfficeState)
  {
    $this->postOfficeState = $postOfficeState;
  }
  
  public function getPostOfficeState()
  {
    return $this->postOfficeState;
  }
  
  public function setStandardizedAddress(GoogleMapsAddressvalidationV1UspsAddress $standardizedAddress)
  {
    $this->standardizedAddress = $standardizedAddress;
  }
  
  public function getStandardizedAddress()
  {
    return $this->standardizedAddress;
  }
  
  public function setSuitelinkFootnote($suitelinkFootnote)
  {
    $this->suitelinkFootnote = $suitelinkFootnote;
  }
  
  public function getSuitelinkFootnote()
  {
    return $this->suitelinkFootnote;
  }
}


class_alias(GoogleMapsAddressvalidationV1UspsData::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1UspsData');
