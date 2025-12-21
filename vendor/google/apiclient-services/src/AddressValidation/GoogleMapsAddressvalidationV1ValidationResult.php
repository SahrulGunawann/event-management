<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1ValidationResult extends \Google\Model
{
  protected $addressType = GoogleMapsAddressvalidationV1Address::class;
  protected $addressDataType = '';
  protected $englishLatinAddressType = GoogleMapsAddressvalidationV1Address::class;
  protected $englishLatinAddressDataType = '';
  protected $geocodeType = GoogleMapsAddressvalidationV1Geocode::class;
  protected $geocodeDataType = '';
  protected $metadataType = GoogleMapsAddressvalidationV1AddressMetadata::class;
  protected $metadataDataType = '';
  protected $uspsDataType = GoogleMapsAddressvalidationV1UspsData::class;
  protected $uspsDataDataType = '';
  protected $verdictType = GoogleMapsAddressvalidationV1Verdict::class;
  protected $verdictDataType = '';

  
  public function setAddress(GoogleMapsAddressvalidationV1Address $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setEnglishLatinAddress(GoogleMapsAddressvalidationV1Address $englishLatinAddress)
  {
    $this->englishLatinAddress = $englishLatinAddress;
  }
  
  public function getEnglishLatinAddress()
  {
    return $this->englishLatinAddress;
  }
  
  public function setGeocode(GoogleMapsAddressvalidationV1Geocode $geocode)
  {
    $this->geocode = $geocode;
  }
  
  public function getGeocode()
  {
    return $this->geocode;
  }
  
  public function setMetadata(GoogleMapsAddressvalidationV1AddressMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setUspsData(GoogleMapsAddressvalidationV1UspsData $uspsData)
  {
    $this->uspsData = $uspsData;
  }
  
  public function getUspsData()
  {
    return $this->uspsData;
  }
  
  public function setVerdict(GoogleMapsAddressvalidationV1Verdict $verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(GoogleMapsAddressvalidationV1ValidationResult::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1ValidationResult');
