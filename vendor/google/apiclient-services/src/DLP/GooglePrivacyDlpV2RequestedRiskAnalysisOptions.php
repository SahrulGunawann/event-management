<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RequestedRiskAnalysisOptions extends \Google\Model
{
  protected $jobConfigType = GooglePrivacyDlpV2RiskAnalysisJobConfig::class;
  protected $jobConfigDataType = '';

  
  public function setJobConfig(GooglePrivacyDlpV2RiskAnalysisJobConfig $jobConfig)
  {
    $this->jobConfig = $jobConfig;
  }
  
  public function getJobConfig()
  {
    return $this->jobConfig;
  }
}


class_alias(GooglePrivacyDlpV2RequestedRiskAnalysisOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2RequestedRiskAnalysisOptions');
