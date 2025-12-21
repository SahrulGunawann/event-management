<?php


namespace Google\Service\Calendar;

class ConferenceProperties extends \Google\Collection
{
  protected $collection_key = 'allowedConferenceSolutionTypes';
  
  public $allowedConferenceSolutionTypes;

  
  public function setAllowedConferenceSolutionTypes($allowedConferenceSolutionTypes)
  {
    $this->allowedConferenceSolutionTypes = $allowedConferenceSolutionTypes;
  }
  
  public function getAllowedConferenceSolutionTypes()
  {
    return $this->allowedConferenceSolutionTypes;
  }
}


class_alias(ConferenceProperties::class, 'Google_Service_Calendar_ConferenceProperties');
