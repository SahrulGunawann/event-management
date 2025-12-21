<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TimePartConfig extends \Google\Model
{
  
  public const PART_TO_EXTRACT_TIME_PART_UNSPECIFIED = 'TIME_PART_UNSPECIFIED';
  
  public const PART_TO_EXTRACT_YEAR = 'YEAR';
  
  public const PART_TO_EXTRACT_MONTH = 'MONTH';
  
  public const PART_TO_EXTRACT_DAY_OF_MONTH = 'DAY_OF_MONTH';
  
  public const PART_TO_EXTRACT_DAY_OF_WEEK = 'DAY_OF_WEEK';
  
  public const PART_TO_EXTRACT_WEEK_OF_YEAR = 'WEEK_OF_YEAR';
  
  public const PART_TO_EXTRACT_HOUR_OF_DAY = 'HOUR_OF_DAY';
  
  public $partToExtract;

  
  public function setPartToExtract($partToExtract)
  {
    $this->partToExtract = $partToExtract;
  }
  
  public function getPartToExtract()
  {
    return $this->partToExtract;
  }
}


class_alias(GooglePrivacyDlpV2TimePartConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2TimePartConfig');
