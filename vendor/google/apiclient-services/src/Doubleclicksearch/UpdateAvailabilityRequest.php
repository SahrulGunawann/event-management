<?php


namespace Google\Service\Doubleclicksearch;

class UpdateAvailabilityRequest extends \Google\Collection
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


class_alias(UpdateAvailabilityRequest::class, 'Google_Service_Doubleclicksearch_UpdateAvailabilityRequest');
