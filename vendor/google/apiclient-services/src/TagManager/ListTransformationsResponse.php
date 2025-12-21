<?php


namespace Google\Service\TagManager;

class ListTransformationsResponse extends \Google\Collection
{
  protected $collection_key = 'transformation';
  
  public $nextPageToken;
  protected $transformationType = Transformation::class;
  protected $transformationDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransformation($transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
}


class_alias(ListTransformationsResponse::class, 'Google_Service_TagManager_ListTransformationsResponse');
