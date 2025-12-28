<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateDlpJobRequest extends \Google\Model
{
  protected $inspectJobType = GooglePrivacyDlpV2InspectJobConfig::class;
  protected $inspectJobDataType = '';
  
  public $jobId;
  
  public $locationId;
  protected $riskJobType = GooglePrivacyDlpV2RiskAnalysisJobConfig::class;
  protected $riskJobDataType = '';

  
  public function setInspectJob(GooglePrivacyDlpV2InspectJobConfig $inspectJob)
  {
    $this->inspectJob = $inspectJob;
  }
  
  public function getInspectJob()
  {
    return $this->inspectJob;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setRiskJob(GooglePrivacyDlpV2RiskAnalysisJobConfig $riskJob)
  {
    $this->riskJob = $riskJob;
  }
  
  public function getRiskJob()
  {
    return $this->riskJob;
  }
}


class_alias(GooglePrivacyDlpV2CreateDlpJobRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateDlpJobRequest');
