<?php


namespace Google\Service\Dataflow;

class ProgressTimeseries extends \Google\Collection
{
  protected $collection_key = 'dataPoints';
  
  public $currentProgress;
  protected $dataPointsType = Point::class;
  protected $dataPointsDataType = 'array';

  public function setCurrentProgress($currentProgress)
  {
    $this->currentProgress = $currentProgress;
  }
  public function getCurrentProgress()
  {
    return $this->currentProgress;
  }
  
  public function setDataPoints($dataPoints)
  {
    $this->dataPoints = $dataPoints;
  }
  
  public function getDataPoints()
  {
    return $this->dataPoints;
  }
}


class_alias(ProgressTimeseries::class, 'Google_Service_Dataflow_ProgressTimeseries');
