<?php


namespace Google\Service\Fitness;

class AggregateBucket extends \Google\Collection
{
  public const TYPE_unknown = 'unknown';
  
  public const TYPE_time = 'time';
  
  public const TYPE_session = 'session';
  
  public const TYPE_activityType = 'activityType';
  
  public const TYPE_activitySegment = 'activitySegment';
  protected $collection_key = 'dataset';
  
  public $activity;
  protected $datasetType = Dataset::class;
  protected $datasetDataType = 'array';
  
  public $endTimeMillis;
  protected $sessionType = Session::class;
  protected $sessionDataType = '';
  
  public $startTimeMillis;
  
  public $type;

  
  public function setActivity($activity)
  {
    $this->activity = $activity;
  }
  
  public function getActivity()
  {
    return $this->activity;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setEndTimeMillis($endTimeMillis)
  {
    $this->endTimeMillis = $endTimeMillis;
  }
  
  public function getEndTimeMillis()
  {
    return $this->endTimeMillis;
  }
  
  public function setSession(Session $session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setStartTimeMillis($startTimeMillis)
  {
    $this->startTimeMillis = $startTimeMillis;
  }
  
  public function getStartTimeMillis()
  {
    return $this->startTimeMillis;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AggregateBucket::class, 'Google_Service_Fitness_AggregateBucket');
