<?php


namespace Google\Service\Sheets;

class DeveloperMetadata extends \Google\Model
{
  
  public const VISIBILITY_DEVELOPER_METADATA_VISIBILITY_UNSPECIFIED = 'DEVELOPER_METADATA_VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_DOCUMENT = 'DOCUMENT';
  
  public const VISIBILITY_PROJECT = 'PROJECT';
  protected $locationType = DeveloperMetadataLocation::class;
  protected $locationDataType = '';
  
  public $metadataId;
  
  public $metadataKey;
  
  public $metadataValue;
  
  public $visibility;

  
  public function setLocation(DeveloperMetadataLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMetadataId($metadataId)
  {
    $this->metadataId = $metadataId;
  }
  
  public function getMetadataId()
  {
    return $this->metadataId;
  }
  
  public function setMetadataKey($metadataKey)
  {
    $this->metadataKey = $metadataKey;
  }
  
  public function getMetadataKey()
  {
    return $this->metadataKey;
  }
  
  public function setMetadataValue($metadataValue)
  {
    $this->metadataValue = $metadataValue;
  }
  
  public function getMetadataValue()
  {
    return $this->metadataValue;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(DeveloperMetadata::class, 'Google_Service_Sheets_DeveloperMetadata');
