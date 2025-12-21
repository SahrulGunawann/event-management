<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListAnnotatedDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'annotatedDatasets';
  protected $annotatedDatasetsType = GoogleCloudDatalabelingV1beta1AnnotatedDataset::class;
  protected $annotatedDatasetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnnotatedDatasets($annotatedDatasets)
  {
    $this->annotatedDatasets = $annotatedDatasets;
  }
  
  public function getAnnotatedDatasets()
  {
    return $this->annotatedDatasets;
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


class_alias(GoogleCloudDatalabelingV1beta1ListAnnotatedDatasetsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListAnnotatedDatasetsResponse');
