<?php


namespace Google\Service\AnalyticsData;

class V1betaAudienceDimensionValue extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(V1betaAudienceDimensionValue::class, 'Google_Service_AnalyticsData_V1betaAudienceDimensionValue');
