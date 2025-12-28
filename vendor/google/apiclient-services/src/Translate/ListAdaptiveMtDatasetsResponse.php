<?php


namespace Google\Service\Translate;

class ListAdaptiveMtDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'adaptiveMtDatasets';
  protected $adaptiveMtDatasetsType = AdaptiveMtDataset::class;
  protected $adaptiveMtDatasetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdaptiveMtDatasets($adaptiveMtDatasets)
  {
    $this->adaptiveMtDatasets = $adaptiveMtDatasets;
  }
  
  public function getAdaptiveMtDatasets()
  {
    return $this->adaptiveMtDatasets;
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


class_alias(ListAdaptiveMtDatasetsResponse::class, 'Google_Service_Translate_ListAdaptiveMtDatasetsResponse');
