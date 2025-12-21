<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1RiskAssessmentEntry extends \Google\Model
{
  
  public const PROVIDER_RISK_ASSESSMENT_PROVIDER_UNSPECIFIED = 'RISK_ASSESSMENT_PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_RISK_ASSESSMENT_PROVIDER_CRXCAVATOR = 'RISK_ASSESSMENT_PROVIDER_CRXCAVATOR';
  
  public const PROVIDER_RISK_ASSESSMENT_PROVIDER_SPIN_AI = 'RISK_ASSESSMENT_PROVIDER_SPIN_AI';
  
  public const PROVIDER_RISK_ASSESSMENT_PROVIDER_LAYERX = 'RISK_ASSESSMENT_PROVIDER_LAYERX';
  
  public const RISK_LEVEL_RISK_LEVEL_UNSPECIFIED = 'RISK_LEVEL_UNSPECIFIED';
  
  public const RISK_LEVEL_RISK_LEVEL_LOW = 'RISK_LEVEL_LOW';
  
  public const RISK_LEVEL_RISK_LEVEL_MEDIUM = 'RISK_LEVEL_MEDIUM';
  
  public const RISK_LEVEL_RISK_LEVEL_HIGH = 'RISK_LEVEL_HIGH';
  
  public $provider;
  protected $riskAssessmentType = GoogleChromeManagementV1RiskAssessment::class;
  protected $riskAssessmentDataType = '';
  
  public $riskLevel;

  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setRiskAssessment(GoogleChromeManagementV1RiskAssessment $riskAssessment)
  {
    $this->riskAssessment = $riskAssessment;
  }
  
  public function getRiskAssessment()
  {
    return $this->riskAssessment;
  }
  
  public function setRiskLevel($riskLevel)
  {
    $this->riskLevel = $riskLevel;
  }
  
  public function getRiskLevel()
  {
    return $this->riskLevel;
  }
}


class_alias(GoogleChromeManagementV1RiskAssessmentEntry::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1RiskAssessmentEntry');
