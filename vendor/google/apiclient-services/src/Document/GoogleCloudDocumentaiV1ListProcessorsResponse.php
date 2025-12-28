<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListProcessorsResponse extends \Google\Collection
{
  protected $collection_key = 'processors';
  
  public $nextPageToken;
  protected $processorsType = GoogleCloudDocumentaiV1Processor::class;
  protected $processorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProcessors($processors)
  {
    $this->processors = $processors;
  }
  
  public function getProcessors()
  {
    return $this->processors;
  }
}


class_alias(GoogleCloudDocumentaiV1ListProcessorsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListProcessorsResponse');
