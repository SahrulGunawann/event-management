<?php


namespace Google\Service\Sheets;

class PivotGroupRule extends \Google\Model
{
  protected $dateTimeRuleType = DateTimeRule::class;
  protected $dateTimeRuleDataType = '';
  protected $histogramRuleType = HistogramRule::class;
  protected $histogramRuleDataType = '';
  protected $manualRuleType = ManualRule::class;
  protected $manualRuleDataType = '';

  
  public function setDateTimeRule(DateTimeRule $dateTimeRule)
  {
    $this->dateTimeRule = $dateTimeRule;
  }
  
  public function getDateTimeRule()
  {
    return $this->dateTimeRule;
  }
  
  public function setHistogramRule(HistogramRule $histogramRule)
  {
    $this->histogramRule = $histogramRule;
  }
  
  public function getHistogramRule()
  {
    return $this->histogramRule;
  }
  
  public function setManualRule(ManualRule $manualRule)
  {
    $this->manualRule = $manualRule;
  }
  
  public function getManualRule()
  {
    return $this->manualRule;
  }
}


class_alias(PivotGroupRule::class, 'Google_Service_Sheets_PivotGroupRule');
