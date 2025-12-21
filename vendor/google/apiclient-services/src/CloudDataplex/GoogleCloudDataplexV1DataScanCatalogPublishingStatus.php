<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanCatalogPublishingStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDataplexV1DataScanCatalogPublishingStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanCatalogPublishingStatus');
