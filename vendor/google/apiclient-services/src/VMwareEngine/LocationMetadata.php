<?php


namespace Google\Service\VMwareEngine;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'capabilities';
  
  public $capabilities;

  
  public function setCapabilities($capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_VMwareEngine_LocationMetadata');
