<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceAttribution extends \Google\Model
{
  
  public $provider;
  
  public $providerUri;

  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setProviderUri($providerUri)
  {
    $this->providerUri = $providerUri;
  }
  
  public function getProviderUri()
  {
    return $this->providerUri;
  }
}


class_alias(GoogleMapsPlacesV1PlaceAttribution::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceAttribution');
