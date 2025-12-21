<?php


namespace Google\Service\Calendar;

class ConferenceParameters extends \Google\Model
{
  protected $addOnParametersType = ConferenceParametersAddOnParameters::class;
  protected $addOnParametersDataType = '';

  
  public function setAddOnParameters(ConferenceParametersAddOnParameters $addOnParameters)
  {
    $this->addOnParameters = $addOnParameters;
  }
  
  public function getAddOnParameters()
  {
    return $this->addOnParameters;
  }
}


class_alias(ConferenceParameters::class, 'Google_Service_Calendar_ConferenceParameters');
