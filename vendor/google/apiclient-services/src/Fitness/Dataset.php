<?php


namespace Google\Service\Fitness;

class Dataset extends \Google\Collection
{
  protected $collection_key = 'point';
  
  public $dataSourceId;
  
  public $maxEndTimeNs;
  
  public $minStartTimeNs;
  
  public $nextPageToken;
  protected $pointType = DataPoint::class;
  protected $pointDataType = 'array';

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setMaxEndTimeNs($maxEndTimeNs)
  {
    $this->maxEndTimeNs = $maxEndTimeNs;
  }
  
  public function getMaxEndTimeNs()
  {
    return $this->maxEndTimeNs;
  }
  
  public function setMinStartTimeNs($minStartTimeNs)
  {
    $this->minStartTimeNs = $minStartTimeNs;
  }
  
  public function getMinStartTimeNs()
  {
    return $this->minStartTimeNs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPoint($point)
  {
    $this->point = $point;
  }
  
  public function getPoint()
  {
    return $this->point;
  }
}


class_alias(Dataset::class, 'Google_Service_Fitness_Dataset');
