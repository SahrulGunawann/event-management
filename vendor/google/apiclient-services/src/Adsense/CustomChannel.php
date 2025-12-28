<?php


namespace Google\Service\Adsense;

class CustomChannel extends \Google\Model
{
  
  public $active;
  
  public $displayName;
  
  public $name;
  
  public $reportingDimensionId;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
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
}


class_alias(CustomChannel::class, 'Google_Service_Adsense_CustomChannel');
