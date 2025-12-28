<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p1beta1AsyncBatchAnnotateFilesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = GoogleCloudVisionV1p1beta1AsyncAnnotateFileResponse::class;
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


class_alias(GoogleCloudVisionV1p1beta1AsyncBatchAnnotateFilesResponse::class, 'Google_Service_Vision_GoogleCloudVisionV1p1beta1AsyncBatchAnnotateFilesResponse');
