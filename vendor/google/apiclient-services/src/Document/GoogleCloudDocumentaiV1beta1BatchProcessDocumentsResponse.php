<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1BatchProcessDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = GoogleCloudDocumentaiV1beta1ProcessDocumentResponse::class;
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


class_alias(GoogleCloudDocumentaiV1beta1BatchProcessDocumentsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1BatchProcessDocumentsResponse');
