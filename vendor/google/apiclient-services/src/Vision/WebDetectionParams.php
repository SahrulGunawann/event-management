<?php


namespace Google\Service\Vision;

class WebDetectionParams extends \Google\Model
{
  
  public $includeGeoResults;

  
  public function setIncludeGeoResults($includeGeoResults)
  {
    $this->includeGeoResults = $includeGeoResults;
  }
  
  public function getIncludeGeoResults()
  {
    return $this->includeGeoResults;
  }
}


class_alias(WebDetectionParams::class, 'Google_Service_Vision_WebDetectionParams');
