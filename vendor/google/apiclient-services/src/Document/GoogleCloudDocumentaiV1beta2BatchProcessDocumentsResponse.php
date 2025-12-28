<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2BatchProcessDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = GoogleCloudDocumentaiV1beta2ProcessDocumentResponse::class;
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


class_alias(GoogleCloudDocumentaiV1beta2BatchProcessDocumentsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2BatchProcessDocumentsResponse');
