<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryChartDataDataPoint extends \Google\Model
{
  
  public $label;
  
  public $value;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ReportSummaryChartDataDataPoint::class, 'Google_Service_MigrationCenterAPI_ReportSummaryChartDataDataPoint');
