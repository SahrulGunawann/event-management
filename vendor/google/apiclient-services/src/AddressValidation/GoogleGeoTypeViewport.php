<?php


namespace Google\Service\AddressValidation;

class GoogleGeoTypeViewport extends \Google\Model
{
  protected $highType = GoogleTypeLatLng::class;
  protected $highDataType = '';
  protected $lowType = GoogleTypeLatLng::class;
  protected $lowDataType = '';

  
  public function setHigh(GoogleTypeLatLng $high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setLow(GoogleTypeLatLng $low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
}


class_alias(GoogleGeoTypeViewport::class, 'Google_Service_AddressValidation_GoogleGeoTypeViewport');
