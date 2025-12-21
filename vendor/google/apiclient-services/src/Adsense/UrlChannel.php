<?php


namespace Google\Service\Adsense;

class UrlChannel extends \Google\Model
{
  
  public $name;
  
  public $reportingDimensionId;
  
  public $uriPattern;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportingDimensionId($reportingDimensionId)
  {
    $this->reportingDimensionId = $reportingDimensionId;
  }
  
  public function getReportingDimensionId()
  {
    return $this->reportingDimensionId;
  }
  
  public function setUriPattern($uriPattern)
  {
    $this->uriPattern = $uriPattern;
  }
  
  public function getUriPattern()
  {
    return $this->uriPattern;
  }
}


class_alias(UrlChannel::class, 'Google_Service_Adsense_UrlChannel');
