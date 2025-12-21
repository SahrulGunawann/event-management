<?php


namespace Google\Service\Vision;

class BatchAnnotateImagesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = AnnotateImageResponse::class;
  protected $responsesDataType = 'array';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(BatchAnnotateImagesResponse::class, 'Google_Service_Vision_BatchAnnotateImagesResponse');
