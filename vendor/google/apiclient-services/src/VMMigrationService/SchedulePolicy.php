<?php


namespace Google\Service\VMMigrationService;

class SchedulePolicy extends \Google\Model
{
  
  public $idleDuration;
  
  public $skipOsAdaptation;

  
  public function setIdleDuration($idleDuration)
  {
    $this->idleDuration = $idleDuration;
  }
  
  public function getIdleDuration()
  {
    return $this->idleDuration;
  }
  
  public function setSkipOsAdaptation($skipOsAdaptation)
  {
    $this->skipOsAdaptation = $skipOsAdaptation;
  }
  
  public function getSkipOsAdaptation()
  {
    return $this->skipOsAdaptation;
  }
}


class_alias(SchedulePolicy::class, 'Google_Service_VMMigrationService_SchedulePolicy');
