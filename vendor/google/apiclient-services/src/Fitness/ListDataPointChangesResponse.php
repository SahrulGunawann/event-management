<?php


namespace Google\Service\Fitness;

class ListDataPointChangesResponse extends \Google\Collection
{
  protected $collection_key = 'insertedDataPoint';
  
  public $dataSourceId;
  protected $deletedDataPointType = DataPoint::class;
  protected $deletedDataPointDataType = 'array';
  protected $insertedDataPointType = DataPoint::class;
  protected $insertedDataPointDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setDeletedDataPoint($deletedDataPoint)
  {
    $this->deletedDataPoint = $deletedDataPoint;
  }
  
  public function getDeletedDataPoint()
  {
    return $this->deletedDataPoint;
  }
  
  public function setInsertedDataPoint($insertedDataPoint)
  {
    $this->insertedDataPoint = $insertedDataPoint;
  }
  
  public function getInsertedDataPoint()
  {
    return $this->insertedDataPoint;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDataPointChangesResponse::class, 'Google_Service_Fitness_ListDataPointChangesResponse');
