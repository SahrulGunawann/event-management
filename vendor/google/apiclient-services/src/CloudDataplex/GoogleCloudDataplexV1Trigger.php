<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Trigger extends \Google\Model
{
  protected $onDemandType = GoogleCloudDataplexV1TriggerOnDemand::class;
  protected $onDemandDataType = '';
  protected $oneTimeType = GoogleCloudDataplexV1TriggerOneTime::class;
  protected $oneTimeDataType = '';
  protected $scheduleType = GoogleCloudDataplexV1TriggerSchedule::class;
  protected $scheduleDataType = '';

  
  public function setOnDemand(GoogleCloudDataplexV1TriggerOnDemand $onDemand)
  {
    $this->onDemand = $onDemand;
  }
  
  public function getOnDemand()
  {
    return $this->onDemand;
  }
  
  public function setOneTime(GoogleCloudDataplexV1TriggerOneTime $oneTime)
  {
    $this->oneTime = $oneTime;
  }
  
  public function getOneTime()
  {
    return $this->oneTime;
  }
  
  public function setSchedule(GoogleCloudDataplexV1TriggerSchedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(GoogleCloudDataplexV1Trigger::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Trigger');
