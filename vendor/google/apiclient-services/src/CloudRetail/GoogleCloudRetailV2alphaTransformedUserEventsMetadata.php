<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaTransformedUserEventsMetadata extends \Google\Model
{
  
  public $sourceEventsCount;
  
  public $transformedEventsCount;

  
  public function setSourceEventsCount($sourceEventsCount)
  {
    $this->sourceEventsCount = $sourceEventsCount;
  }
  
  public function getSourceEventsCount()
  {
    return $this->sourceEventsCount;
  }
  
  public function setTransformedEventsCount($transformedEventsCount)
  {
    $this->transformedEventsCount = $transformedEventsCount;
  }
  
  public function getTransformedEventsCount()
  {
    return $this->transformedEventsCount;
  }
}


class_alias(GoogleCloudRetailV2alphaTransformedUserEventsMetadata::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaTransformedUserEventsMetadata');
