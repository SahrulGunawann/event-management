<?php


namespace Google\Service\Sheets;

class ConditionalFormatRule extends \Google\Collection
{
  protected $collection_key = 'ranges';
  protected $booleanRuleType = BooleanRule::class;
  protected $booleanRuleDataType = '';
  protected $gradientRuleType = GradientRule::class;
  protected $gradientRuleDataType = '';
  protected $rangesType = GridRange::class;
  protected $rangesDataType = 'array';

  
  public function setBooleanRule(BooleanRule $booleanRule)
  {
    $this->booleanRule = $booleanRule;
  }
  
  public function getBooleanRule()
  {
    return $this->booleanRule;
  }
  
  public function setGradientRule(GradientRule $gradientRule)
  {
    $this->gradientRule = $gradientRule;
  }
  
  public function getGradientRule()
  {
    return $this->gradientRule;
  }
  
  public function setRanges($ranges)
  {
    $this->ranges = $ranges;
  }
  
  public function getRanges()
  {
    return $this->ranges;
  }
}


class_alias(ConditionalFormatRule::class, 'Google_Service_Sheets_ConditionalFormatRule');
