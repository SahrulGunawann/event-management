<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListProcessorVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'processorVersions';
  
  public $nextPageToken;
  protected $processorVersionsType = GoogleCloudDocumentaiV1ProcessorVersion::class;
  protected $processorVersionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProcessorVersions($processorVersions)
  {
    $this->processorVersions = $processorVersions;
  }
  
  public function getProcessorVersions()
  {
    return $this->processorVersions;
  }
}


class_alias(GoogleCloudDocumentaiV1ListProcessorVersionsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListProcessorVersionsResponse');
