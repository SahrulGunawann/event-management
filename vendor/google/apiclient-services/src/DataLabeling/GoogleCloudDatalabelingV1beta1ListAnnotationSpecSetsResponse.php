<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListAnnotationSpecSetsResponse extends \Google\Collection
{
  protected $collection_key = 'annotationSpecSets';
  protected $annotationSpecSetsType = GoogleCloudDatalabelingV1beta1AnnotationSpecSet::class;
  protected $annotationSpecSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnnotationSpecSets($annotationSpecSets)
  {
    $this->annotationSpecSets = $annotationSpecSets;
  }
  
  public function getAnnotationSpecSets()
  {
    return $this->annotationSpecSets;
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


class_alias(GoogleCloudDatalabelingV1beta1ListAnnotationSpecSetsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListAnnotationSpecSetsResponse');
