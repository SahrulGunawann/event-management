<?php


namespace Google\Service\DisplayVideo;

class GeoRegionAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_UNKNOWN = 'GEO_REGION_TYPE_UNKNOWN';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_OTHER = 'GEO_REGION_TYPE_OTHER';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_COUNTRY = 'GEO_REGION_TYPE_COUNTRY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_REGION = 'GEO_REGION_TYPE_REGION';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_TERRITORY = 'GEO_REGION_TYPE_TERRITORY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_PROVINCE = 'GEO_REGION_TYPE_PROVINCE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_STATE = 'GEO_REGION_TYPE_STATE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_PREFECTURE = 'GEO_REGION_TYPE_PREFECTURE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_GOVERNORATE = 'GEO_REGION_TYPE_GOVERNORATE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_CANTON = 'GEO_REGION_TYPE_CANTON';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_UNION_TERRITORY = 'GEO_REGION_TYPE_UNION_TERRITORY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_AUTONOMOUS_COMMUNITY = 'GEO_REGION_TYPE_AUTONOMOUS_COMMUNITY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_DMA_REGION = 'GEO_REGION_TYPE_DMA_REGION';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_METRO = 'GEO_REGION_TYPE_METRO';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_CONGRESSIONAL_DISTRICT = 'GEO_REGION_TYPE_CONGRESSIONAL_DISTRICT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_COUNTY = 'GEO_REGION_TYPE_COUNTY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_MUNICIPALITY = 'GEO_REGION_TYPE_MUNICIPALITY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_CITY = 'GEO_REGION_TYPE_CITY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_POSTAL_CODE = 'GEO_REGION_TYPE_POSTAL_CODE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_DEPARTMENT = 'GEO_REGION_TYPE_DEPARTMENT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_AIRPORT = 'GEO_REGION_TYPE_AIRPORT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_TV_REGION = 'GEO_REGION_TYPE_TV_REGION';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_OKRUG = 'GEO_REGION_TYPE_OKRUG';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_BOROUGH = 'GEO_REGION_TYPE_BOROUGH';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_CITY_REGION = 'GEO_REGION_TYPE_CITY_REGION';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_ARRONDISSEMENT = 'GEO_REGION_TYPE_ARRONDISSEMENT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_NEIGHBORHOOD = 'GEO_REGION_TYPE_NEIGHBORHOOD';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_UNIVERSITY = 'GEO_REGION_TYPE_UNIVERSITY';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_DISTRICT = 'GEO_REGION_TYPE_DISTRICT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_NATIONAL_PARK = 'GEO_REGION_TYPE_NATIONAL_PARK';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_BARRIO = 'GEO_REGION_TYPE_BARRIO';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_SUB_WARD = 'GEO_REGION_TYPE_SUB_WARD';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_MUNICIPALITY_DISTRICT = 'GEO_REGION_TYPE_MUNICIPALITY_DISTRICT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_SUB_DISTRICT = 'GEO_REGION_TYPE_SUB_DISTRICT';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_QUARTER = 'GEO_REGION_TYPE_QUARTER';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_DIVISION = 'GEO_REGION_TYPE_DIVISION';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_COMMUNE = 'GEO_REGION_TYPE_COMMUNE';
  
  public const GEO_REGION_TYPE_GEO_REGION_TYPE_COLLOQUIAL_AREA = 'GEO_REGION_TYPE_COLLOQUIAL_AREA';
  
  public $displayName;
  
  public $geoRegionType;
  
  public $negative;
  
  public $targetingOptionId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGeoRegionType($geoRegionType)
  {
    $this->geoRegionType = $geoRegionType;
  }
  
  public function getGeoRegionType()
  {
    return $this->geoRegionType;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
  
  public function setTargetingOptionId($targetingOptionId)
  {
    $this->targetingOptionId = $targetingOptionId;
  }
  
  public function getTargetingOptionId()
  {
    return $this->targetingOptionId;
  }
}


class_alias(GeoRegionAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_GeoRegionAssignedTargetingOptionDetails');
