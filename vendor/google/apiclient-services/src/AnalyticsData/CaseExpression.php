<?php


namespace Google\Service\AnalyticsData;

class CaseExpression extends \Google\Model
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


class_alias(CaseExpression::class, 'Google_Service_AnalyticsData_CaseExpression');
