<?php


namespace Google\Service\Vision;

class BatchAnnotateFilesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = AnnotateFileResponse::class;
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


class_alias(BatchAnnotateFilesResponse::class, 'Google_Service_Vision_BatchAnnotateFilesResponse');
