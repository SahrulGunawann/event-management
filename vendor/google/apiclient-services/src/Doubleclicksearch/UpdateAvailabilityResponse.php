<?php


namespace Google\Service\Doubleclicksearch;

class UpdateAvailabilityResponse extends \Google\Collection
{
  protected $collection_key = 'availabilities';
  protected $availabilitiesType = Availability::class;
  protected $availabilitiesDataType = 'array';

  
  public function setAvailabilities($availabilities)
  {
    $this->availabilities = $availabilities;
  }
  
  public function getAvailabilities()
  {
    return $this->availabilities;
  }
}


class_alias(UpdateAvailabilityResponse::class, 'Google_Service_Doubleclicksearch_UpdateAvailabilityResponse');
