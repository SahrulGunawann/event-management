<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1EVChargeOptionsConnectorAggregation extends \Google\Model
{
  
  public const TYPE_EV_CONNECTOR_TYPE_UNSPECIFIED = 'EV_CONNECTOR_TYPE_UNSPECIFIED';
  
  public const TYPE_EV_CONNECTOR_TYPE_OTHER = 'EV_CONNECTOR_TYPE_OTHER';
  
  public const TYPE_EV_CONNECTOR_TYPE_J1772 = 'EV_CONNECTOR_TYPE_J1772';
  
  public const TYPE_EV_CONNECTOR_TYPE_TYPE_2 = 'EV_CONNECTOR_TYPE_TYPE_2';
  
  public const TYPE_EV_CONNECTOR_TYPE_CHADEMO = 'EV_CONNECTOR_TYPE_CHADEMO';
  
  public const TYPE_EV_CONNECTOR_TYPE_CCS_COMBO_1 = 'EV_CONNECTOR_TYPE_CCS_COMBO_1';
  
  public const TYPE_EV_CONNECTOR_TYPE_CCS_COMBO_2 = 'EV_CONNECTOR_TYPE_CCS_COMBO_2';
  
  public const TYPE_EV_CONNECTOR_TYPE_TESLA = 'EV_CONNECTOR_TYPE_TESLA';
  
  public const TYPE_EV_CONNECTOR_TYPE_UNSPECIFIED_GB_T = 'EV_CONNECTOR_TYPE_UNSPECIFIED_GB_T';
  
  public const TYPE_EV_CONNECTOR_TYPE_UNSPECIFIED_WALL_OUTLET = 'EV_CONNECTOR_TYPE_UNSPECIFIED_WALL_OUTLET';
  
  public const TYPE_EV_CONNECTOR_TYPE_NACS = 'EV_CONNECTOR_TYPE_NACS';
  
  public $availabilityLastUpdateTime;
  
  public $availableCount;
  
  public $count;
  
  public $maxChargeRateKw;
  
  public $outOfServiceCount;
  
  public $type;

  
  public function setAvailabilityLastUpdateTime($availabilityLastUpdateTime)
  {
    $this->availabilityLastUpdateTime = $availabilityLastUpdateTime;
  }
  
  public function getAvailabilityLastUpdateTime()
  {
    return $this->availabilityLastUpdateTime;
  }
  
  public function setAvailableCount($availableCount)
  {
    $this->availableCount = $availableCount;
  }
  
  public function getAvailableCount()
  {
    return $this->availableCount;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  public function setMaxChargeRateKw($maxChargeRateKw)
  {
    $this->maxChargeRateKw = $maxChargeRateKw;
  }
  public function getMaxChargeRateKw()
  {
    return $this->maxChargeRateKw;
  }
  
  public function setOutOfServiceCount($outOfServiceCount)
  {
    $this->outOfServiceCount = $outOfServiceCount;
  }
  
  public function getOutOfServiceCount()
  {
    return $this->outOfServiceCount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleMapsPlacesV1EVChargeOptionsConnectorAggregation::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1EVChargeOptionsConnectorAggregation');
