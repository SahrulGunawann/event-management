<?php


namespace Google\Service\ContainerAnalysis;

class ExportSBOMRequest extends \Google\Model
{
  protected $cloudStorageLocationType = CloudStorageLocation::class;
  protected $cloudStorageLocationDataType = '';

  
  public function setCloudStorageLocation(CloudStorageLocation $cloudStorageLocation)
  {
    $this->cloudStorageLocation = $cloudStorageLocation;
  }
  
  public function getCloudStorageLocation()
  {
    return $this->cloudStorageLocation;
  }
}


class_alias(ExportSBOMRequest::class, 'Google_Service_ContainerAnalysis_ExportSBOMRequest');
