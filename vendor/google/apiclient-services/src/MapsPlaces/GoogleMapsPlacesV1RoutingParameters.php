<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1RoutingParameters extends \Google\Model
{
  
  public const ROUTING_PREFERENCE_ROUTING_PREFERENCE_UNSPECIFIED = 'ROUTING_PREFERENCE_UNSPECIFIED';
  
  public const ROUTING_PREFERENCE_TRAFFIC_UNAWARE = 'TRAFFIC_UNAWARE';
  
  public const ROUTING_PREFERENCE_TRAFFIC_AWARE = 'TRAFFIC_AWARE';
  
  public const ROUTING_PREFERENCE_TRAFFIC_AWARE_OPTIMAL = 'TRAFFIC_AWARE_OPTIMAL';
  
  public const TRAVEL_MODE_TRAVEL_MODE_UNSPECIFIED = 'TRAVEL_MODE_UNSPECIFIED';
  
  public const TRAVEL_MODE_DRIVE = 'DRIVE';
  
  public const TRAVEL_MODE_BICYCLE = 'BICYCLE';
  
  public const TRAVEL_MODE_WALK = 'WALK';
  
  public const TRAVEL_MODE_TWO_WHEELER = 'TWO_WHEELER';
  protected $originType = GoogleTypeLatLng::class;
  protected $originDataType = '';
  protected $routeModifiersType = GoogleMapsPlacesV1RouteModifiers::class;
  protected $routeModifiersDataType = '';
  
  public $routingPreference;
  
  public $travelMode;

  
  public function setOrigin(GoogleTypeLatLng $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setRouteModifiers(GoogleMapsPlacesV1RouteModifiers $routeModifiers)
  {
    $this->routeModifiers = $routeModifiers;
  }
  
  public function getRouteModifiers()
  {
    return $this->routeModifiers;
  }
  
  public function setRoutingPreference($routingPreference)
  {
    $this->routingPreference = $routingPreference;
  }
  
  public function getRoutingPreference()
  {
    return $this->routingPreference;
  }
  
  public function setTravelMode($travelMode)
  {
    $this->travelMode = $travelMode;
  }
  
  public function getTravelMode()
  {
    return $this->travelMode;
  }
}


class_alias(GoogleMapsPlacesV1RoutingParameters::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1RoutingParameters');
