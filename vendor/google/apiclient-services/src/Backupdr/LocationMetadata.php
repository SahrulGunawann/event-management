<?php


namespace Google\Service\Backupdr;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'unsupportedFeatures';
  
  public $unsupportedFeatures;

  
  public function setUnsupportedFeatures($unsupportedFeatures)
  {
    $this->unsupportedFeatures = $unsupportedFeatures;
  }
  
  public function getUnsupportedFeatures()
  {
    return $this->unsupportedFeatures;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_Backupdr_LocationMetadata');
