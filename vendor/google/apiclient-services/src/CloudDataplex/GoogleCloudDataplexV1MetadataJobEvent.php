<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobEvent extends \Google\Model
{
  protected $importResultType = GoogleCloudDataplexV1MetadataJobEventImportResult::class;
  protected $importResultDataType = '';
  
  public $message;
  
  public $resource;

  
  public function setImportResult(GoogleCloudDataplexV1MetadataJobEventImportResult $importResult)
  {
    $this->importResult = $importResult;
  }
  
  public function getImportResult()
  {
    return $this->importResult;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobEvent');
