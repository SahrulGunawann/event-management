<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanExecutionSpec extends \Google\Model
{
  
  public $field;
  protected $triggerType = GoogleCloudDataplexV1Trigger::class;
  protected $triggerDataType = '';

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setTrigger(GoogleCloudDataplexV1Trigger $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(GoogleCloudDataplexV1DataScanExecutionSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanExecutionSpec');
