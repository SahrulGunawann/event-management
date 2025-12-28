<?php


namespace Google\Service\DisplayVideo;

class GeoRegionSearchTerms extends \Google\Model
{
  
  public $geoRegionQuery;

  
  public function setGeoRegionQuery($geoRegionQuery)
  {
    $this->geoRegionQuery = $geoRegionQuery;
  }
  
  public function getGeoRegionQuery()
  {
    return $this->geoRegionQuery;
  }
}


class_alias(GeoRegionSearchTerms::class, 'Google_Service_DisplayVideo_GeoRegionSearchTerms');
