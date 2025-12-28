<?php


namespace Google\Service\AnalyticsData;

class V1betaAudienceDimension extends \Google\Model
{
  
  public $dimensionName;

  
  public function setDimensionName($dimensionName)
  {
    $this->dimensionName = $dimensionName;
  }
  
  public function getDimensionName()
  {
    return $this->dimensionName;
  }
}


class_alias(V1betaAudienceDimension::class, 'Google_Service_AnalyticsData_V1betaAudienceDimension');
