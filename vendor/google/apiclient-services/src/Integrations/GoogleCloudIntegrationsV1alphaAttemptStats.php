<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAttemptStats extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAttemptStats::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAttemptStats');
