<?php


namespace Google\Service\ServiceUsage;

class OperationMetadata extends \Google\Collection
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


class_alias(OperationMetadata::class, 'Google_Service_ServiceUsage_OperationMetadata');
