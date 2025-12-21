<?php


namespace Google\Service\Sheets;

class NumberFormat extends \Google\Model
{
  
  public const TYPE_NUMBER_FORMAT_TYPE_UNSPECIFIED = 'NUMBER_FORMAT_TYPE_UNSPECIFIED';
  
  public const TYPE_TEXT = 'TEXT';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_PERCENT = 'PERCENT';
  
  public const TYPE_CURRENCY = 'CURRENCY';
  
  public const TYPE_DATE = 'DATE';
  
  public const TYPE_TIME = 'TIME';
  
  public const TYPE_DATE_TIME = 'DATE_TIME';
  
  public const TYPE_SCIENTIFIC = 'SCIENTIFIC';
  
  public $pattern;
  
  public $type;

  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(NumberFormat::class, 'Google_Service_Sheets_NumberFormat');
