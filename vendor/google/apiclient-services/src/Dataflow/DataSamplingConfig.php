<?php


namespace Google\Service\Dataflow;

class DataSamplingConfig extends \Google\Collection
{
  protected $collection_key = 'behaviors';
  
  public $behaviors;

  
  public function setBehaviors($behaviors)
  {
    $this->behaviors = $behaviors;
  }
  
  public function getBehaviors()
  {
    return $this->behaviors;
  }
}


class_alias(DataSamplingConfig::class, 'Google_Service_Dataflow_DataSamplingConfig');
