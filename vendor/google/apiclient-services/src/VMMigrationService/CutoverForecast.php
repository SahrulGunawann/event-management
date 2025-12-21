<?php


namespace Google\Service\VMMigrationService;

class CutoverForecast extends \Google\Model
{
  
  public $estimatedCutoverJobDuration;

  
  public function setEstimatedCutoverJobDuration($estimatedCutoverJobDuration)
  {
    $this->estimatedCutoverJobDuration = $estimatedCutoverJobDuration;
  }
  
  public function getEstimatedCutoverJobDuration()
  {
    return $this->estimatedCutoverJobDuration;
  }
}


class_alias(CutoverForecast::class, 'Google_Service_VMMigrationService_CutoverForecast');
