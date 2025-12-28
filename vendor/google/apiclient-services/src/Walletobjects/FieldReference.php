<?php


namespace Google\Service\Walletobjects;

class FieldReference extends \Google\Model
{
  
  public const DATE_FORMAT_DATE_FORMAT_UNSPECIFIED = 'DATE_FORMAT_UNSPECIFIED';
  
  public const DATE_FORMAT_DATE_TIME = 'DATE_TIME';
  
  public const DATE_FORMAT_dateTime = 'dateTime';
  
  public const DATE_FORMAT_DATE_ONLY = 'DATE_ONLY';
  
  public const DATE_FORMAT_dateOnly = 'dateOnly';
  
  public const DATE_FORMAT_TIME_ONLY = 'TIME_ONLY';
  
  public const DATE_FORMAT_timeOnly = 'timeOnly';
  
  public const DATE_FORMAT_DATE_TIME_YEAR = 'DATE_TIME_YEAR';
  
  public const DATE_FORMAT_dateTimeYear = 'dateTimeYear';
  
  public const DATE_FORMAT_DATE_YEAR = 'DATE_YEAR';
  
  public const DATE_FORMAT_dateYear = 'dateYear';
  
  public const DATE_FORMAT_YEAR_MONTH = 'YEAR_MONTH';
  
  public const DATE_FORMAT_YEAR_MONTH_DAY = 'YEAR_MONTH_DAY';
  
  public $dateFormat;
  
  public $fieldPath;

  
  public function setDateFormat($dateFormat)
  {
    $this->dateFormat = $dateFormat;
  }
  
  public function getDateFormat()
  {
    return $this->dateFormat;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
}


class_alias(FieldReference::class, 'Google_Service_Walletobjects_FieldReference');
