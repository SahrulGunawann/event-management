<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1RiskAssessmentData extends \Google\Collection
{
  
  public const OVERALL_RISK_LEVEL_RISK_LEVEL_UNSPECIFIED = 'RISK_LEVEL_UNSPECIFIED';
  
  public const OVERALL_RISK_LEVEL_RISK_LEVEL_LOW = 'RISK_LEVEL_LOW';
  
  public const OVERALL_RISK_LEVEL_RISK_LEVEL_MEDIUM = 'RISK_LEVEL_MEDIUM';
  
  public const OVERALL_RISK_LEVEL_RISK_LEVEL_HIGH = 'RISK_LEVEL_HIGH';
  protected $collection_key = 'entries';
  protected $entriesType = GoogleChromeManagementV1RiskAssessmentEntry::class;
  protected $entriesDataType = 'array';
  
  public $overallRiskLevel;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setOverallRiskLevel($overallRiskLevel)
  {
    $this->overallRiskLevel = $overallRiskLevel;
  }
  
  public function getOverallRiskLevel()
  {
    return $this->overallRiskLevel;
  }
}


class_alias(GoogleChromeManagementV1RiskAssessmentData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1RiskAssessmentData');
