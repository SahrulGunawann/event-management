<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV1OperationMetadata extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $resourceNames;

  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(GoogleApiServiceusageV1OperationMetadata::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV1OperationMetadata');
