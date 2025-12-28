<?php


namespace Google\Service\AdMob;

class ReportWarning extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_DATA_BEFORE_ACCOUNT_TIMEZONE_CHANGE = 'DATA_BEFORE_ACCOUNT_TIMEZONE_CHANGE';
  
  public const TYPE_DATA_DELAYED = 'DATA_DELAYED';
  
  public const TYPE_OTHER = 'OTHER';
  
  public const TYPE_REPORT_CURRENCY_NOT_ACCOUNT_CURRENCY = 'REPORT_CURRENCY_NOT_ACCOUNT_CURRENCY';
  
  public $description;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(ReportWarning::class, 'Google_Service_AdMob_ReportWarning');
