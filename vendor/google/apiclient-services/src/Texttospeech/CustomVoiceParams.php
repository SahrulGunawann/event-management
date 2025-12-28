<?php


namespace Google\Service\Texttospeech;

class CustomVoiceParams extends \Google\Model
{
  
  public const REPORTED_USAGE_REPORTED_USAGE_UNSPECIFIED = 'REPORTED_USAGE_UNSPECIFIED';
  
  public const REPORTED_USAGE_REALTIME = 'REALTIME';
  
  public const REPORTED_USAGE_OFFLINE = 'OFFLINE';
  
  public $model;
  
  public $reportedUsage;

  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setReportedUsage($reportedUsage)
  {
    $this->reportedUsage = $reportedUsage;
  }
  
  public function getReportedUsage()
  {
    return $this->reportedUsage;
  }
}


class_alias(CustomVoiceParams::class, 'Google_Service_Texttospeech_CustomVoiceParams');
