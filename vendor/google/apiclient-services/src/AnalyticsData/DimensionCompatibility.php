<?php


namespace Google\Service\AnalyticsData;

class DimensionCompatibility extends \Google\Model
{
  
  public const COMPATIBILITY_COMPATIBILITY_UNSPECIFIED = 'COMPATIBILITY_UNSPECIFIED';
  
  public const COMPATIBILITY_COMPATIBLE = 'COMPATIBLE';
  
  public const COMPATIBILITY_INCOMPATIBLE = 'INCOMPATIBLE';
  
  public $compatibility;
  protected $dimensionMetadataType = DimensionMetadata::class;
  protected $dimensionMetadataDataType = '';

  
  public function setCompatibility($compatibility)
  {
    $this->compatibility = $compatibility;
  }
  
  public function getCompatibility()
  {
    return $this->compatibility;
  }
  
  public function setDimensionMetadata(DimensionMetadata $dimensionMetadata)
  {
    $this->dimensionMetadata = $dimensionMetadata;
  }
  
  public function getDimensionMetadata()
  {
    return $this->dimensionMetadata;
  }
}


class_alias(DimensionCompatibility::class, 'Google_Service_AnalyticsData_DimensionCompatibility');
