<?php


namespace Google\Service\CloudHealthcare;

class ListDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'datasets';
  protected $datasetsType = Dataset::class;
  protected $datasetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatasets($datasets)
  {
    $this->datasets = $datasets;
  }
  
  public function getDatasets()
  {
    return $this->datasets;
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


class_alias(ListDatasetsResponse::class, 'Google_Service_CloudHealthcare_ListDatasetsResponse');
