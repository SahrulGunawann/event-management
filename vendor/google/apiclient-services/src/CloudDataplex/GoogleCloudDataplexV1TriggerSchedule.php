<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TriggerSchedule extends \Google\Model
{
  
  public $cron;

  
  public function setCron($cron)
  {
    $this->cron = $cron;
  }
  
  public function getCron()
  {
    return $this->cron;
  }
}


class_alias(GoogleCloudDataplexV1TriggerSchedule::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TriggerSchedule');
