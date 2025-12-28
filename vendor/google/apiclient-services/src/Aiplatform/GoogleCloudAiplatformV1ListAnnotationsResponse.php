<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListAnnotationsResponse extends \Google\Collection
{
  protected $collection_key = 'annotations';
  protected $annotationsType = GoogleCloudAiplatformV1Annotation::class;
  protected $annotationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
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


class_alias(GoogleCloudAiplatformV1ListAnnotationsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListAnnotationsResponse');
