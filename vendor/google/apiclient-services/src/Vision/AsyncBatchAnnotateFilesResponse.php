<?php


namespace Google\Service\Vision;

class AsyncBatchAnnotateFilesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = AsyncAnnotateFileResponse::class;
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


class_alias(AsyncBatchAnnotateFilesResponse::class, 'Google_Service_Vision_AsyncBatchAnnotateFilesResponse');
