<?php


namespace Google\Service\Spanner;

class CreateInstanceMetadata extends \Google\Model
{
  
  public const EXPECTED_FULFILLMENT_PERIOD_FULFILLMENT_PERIOD_UNSPECIFIED = 'FULFILLMENT_PERIOD_UNSPECIFIED';
  
  public const EXPECTED_FULFILLMENT_PERIOD_FULFILLMENT_PERIOD_NORMAL = 'FULFILLMENT_PERIOD_NORMAL';
  
  public const EXPECTED_FULFILLMENT_PERIOD_FULFILLMENT_PERIOD_EXTENDED = 'FULFILLMENT_PERIOD_EXTENDED';
  
  public $cancelTime;
  
  public $endTime;
  
  public $expectedFulfillmentPeriod;
  protected $instanceType = Instance::class;
  protected $instanceDataType = '';
  
  public $startTime;

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setExpectedFulfillmentPeriod($expectedFulfillmentPeriod)
  {
    $this->expectedFulfillmentPeriod = $expectedFulfillmentPeriod;
  }
  
  public function getExpectedFulfillmentPeriod()
  {
    return $this->expectedFulfillmentPeriod;
  }
  
  public function setInstance(Instance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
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


class_alias(CreateInstanceMetadata::class, 'Google_Service_Spanner_CreateInstanceMetadata');
