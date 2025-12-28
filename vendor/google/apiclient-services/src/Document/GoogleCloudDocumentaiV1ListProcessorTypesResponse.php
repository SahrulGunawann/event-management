<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListProcessorTypesResponse extends \Google\Collection
{
  protected $collection_key = 'processorTypes';
  
  public $nextPageToken;
  protected $processorTypesType = GoogleCloudDocumentaiV1ProcessorType::class;
  protected $processorTypesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProcessorTypes($processorTypes)
  {
    $this->processorTypes = $processorTypes;
  }
  
  public function getProcessorTypes()
  {
    return $this->processorTypes;
  }
}


class_alias(GoogleCloudDocumentaiV1ListProcessorTypesResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListProcessorTypesResponse');
