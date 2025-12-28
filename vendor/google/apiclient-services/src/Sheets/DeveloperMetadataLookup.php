<?php


namespace Google\Service\Sheets;

class DeveloperMetadataLookup extends \Google\Model
{
  
  public const LOCATION_MATCHING_STRATEGY_DEVELOPER_METADATA_LOCATION_MATCHING_STRATEGY_UNSPECIFIED = 'DEVELOPER_METADATA_LOCATION_MATCHING_STRATEGY_UNSPECIFIED';
  
  public const LOCATION_MATCHING_STRATEGY_EXACT_LOCATION = 'EXACT_LOCATION';
  
  public const LOCATION_MATCHING_STRATEGY_INTERSECTING_LOCATION = 'INTERSECTING_LOCATION';
  
  public const LOCATION_TYPE_DEVELOPER_METADATA_LOCATION_TYPE_UNSPECIFIED = 'DEVELOPER_METADATA_LOCATION_TYPE_UNSPECIFIED';
  
  public const LOCATION_TYPE_ROW = 'ROW';
  
  public const LOCATION_TYPE_COLUMN = 'COLUMN';
  
  public const LOCATION_TYPE_SHEET = 'SHEET';
  
  public const LOCATION_TYPE_SPREADSHEET = 'SPREADSHEET';
  
  public const VISIBILITY_DEVELOPER_METADATA_VISIBILITY_UNSPECIFIED = 'DEVELOPER_METADATA_VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_DOCUMENT = 'DOCUMENT';
  
  public const VISIBILITY_PROJECT = 'PROJECT';
  
  public $locationMatchingStrategy;
  
  public $locationType;
  
  public $metadataId;
  
  public $metadataKey;
  protected $metadataLocationType = DeveloperMetadataLocation::class;
  protected $metadataLocationDataType = '';
  
  public $metadataValue;
  
  public $visibility;

  
  public function setLocationMatchingStrategy($locationMatchingStrategy)
  {
    $this->locationMatchingStrategy = $locationMatchingStrategy;
  }
  
  public function getLocationMatchingStrategy()
  {
    return $this->locationMatchingStrategy;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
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
  
  public function setMetadataLocation(DeveloperMetadataLocation $metadataLocation)
  {
    $this->metadataLocation = $metadataLocation;
  }
  
  public function getMetadataLocation()
  {
    return $this->metadataLocation;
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


class_alias(DeveloperMetadataLookup::class, 'Google_Service_Sheets_DeveloperMetadataLookup');
