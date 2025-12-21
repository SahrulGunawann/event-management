<?php


namespace Google\Service\FirebaseManagement;

class AnalyticsDetails extends \Google\Collection
{
  protected $collection_key = 'streamMappings';
  protected $analyticsPropertyType = AnalyticsProperty::class;
  protected $analyticsPropertyDataType = '';
  protected $streamMappingsType = StreamMapping::class;
  protected $streamMappingsDataType = 'array';

  
  public function setAnalyticsProperty(AnalyticsProperty $analyticsProperty)
  {
    $this->analyticsProperty = $analyticsProperty;
  }
  
  public function getAnalyticsProperty()
  {
    return $this->analyticsProperty;
  }
  
  public function setStreamMappings($streamMappings)
  {
    $this->streamMappings = $streamMappings;
  }
  
  public function getStreamMappings()
  {
    return $this->streamMappings;
  }
}


class_alias(AnalyticsDetails::class, 'Google_Service_FirebaseManagement_AnalyticsDetails');
