<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1FetchProcessorTypesResponse extends \Google\Collection
{
  protected $collection_key = 'processorTypes';
  protected $processorTypesType = GoogleCloudDocumentaiV1ProcessorType::class;
  protected $processorTypesDataType = 'array';

  
  public function setProcessorTypes($processorTypes)
  {
    $this->processorTypes = $processorTypes;
  }
  
  public function getProcessorTypes()
  {
    return $this->processorTypes;
  }
}


class_alias(GoogleCloudDocumentaiV1FetchProcessorTypesResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1FetchProcessorTypesResponse');
