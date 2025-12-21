<?php


namespace Google\Service\Calendar;

class ConferenceParametersAddOnParameters extends \Google\Model
{
  
  public $parameters;

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(ConferenceParametersAddOnParameters::class, 'Google_Service_Calendar_ConferenceParametersAddOnParameters');
