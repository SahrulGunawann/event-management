<?php


namespace Google\Service\Sheets;

class ChartGroupRule extends \Google\Model
{
  protected $dateTimeRuleType = ChartDateTimeRule::class;
  protected $dateTimeRuleDataType = '';
  protected $histogramRuleType = ChartHistogramRule::class;
  protected $histogramRuleDataType = '';

  
  public function setDateTimeRule(ChartDateTimeRule $dateTimeRule)
  {
    $this->dateTimeRule = $dateTimeRule;
  }
  
  public function getDateTimeRule()
  {
    return $this->dateTimeRule;
  }
  
  public function setHistogramRule(ChartHistogramRule $histogramRule)
  {
    $this->histogramRule = $histogramRule;
  }
  
  public function getHistogramRule()
  {
    return $this->histogramRule;
  }
}


class_alias(ChartGroupRule::class, 'Google_Service_Sheets_ChartGroupRule');
