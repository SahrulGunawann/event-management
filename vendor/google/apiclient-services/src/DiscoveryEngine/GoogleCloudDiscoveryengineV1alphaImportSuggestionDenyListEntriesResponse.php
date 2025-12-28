<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaImportSuggestionDenyListEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  
  public $failedEntriesCount;
  
  public $importedEntriesCount;

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setFailedEntriesCount($failedEntriesCount)
  {
    $this->failedEntriesCount = $failedEntriesCount;
  }
  
  public function getFailedEntriesCount()
  {
    return $this->failedEntriesCount;
  }
  
  public function setImportedEntriesCount($importedEntriesCount)
  {
    $this->importedEntriesCount = $importedEntriesCount;
  }
  
  public function getImportedEntriesCount()
  {
    return $this->importedEntriesCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaImportSuggestionDenyListEntriesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaImportSuggestionDenyListEntriesResponse');
