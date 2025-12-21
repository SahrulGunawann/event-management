<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobExportJobResult extends \Google\Model
{
  
  public $errorMessage;
  
  public $exportedEntries;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setExportedEntries($exportedEntries)
  {
    $this->exportedEntries = $exportedEntries;
  }
  
  public function getExportedEntries()
  {
    return $this->exportedEntries;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobExportJobResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobExportJobResult');
