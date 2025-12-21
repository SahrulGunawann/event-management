<?php


namespace Google\Service\CloudTalentSolution;

class CommuteInfo extends \Google\Model
{
  protected $jobLocationType = Location::class;
  protected $jobLocationDataType = '';
  
  public $travelDuration;

  
  public function setJobLocation(Location $jobLocation)
  {
    $this->jobLocation = $jobLocation;
  }
  
  public function getJobLocation()
  {
    return $this->jobLocation;
  }
  
  public function setTravelDuration($travelDuration)
  {
    $this->travelDuration = $travelDuration;
  }
  
  public function getTravelDuration()
  {
    return $this->travelDuration;
  }
}


class_alias(CommuteInfo::class, 'Google_Service_CloudTalentSolution_CommuteInfo');
