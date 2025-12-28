<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileConfigSnapshot extends \Google\Model
{
  protected $dataProfileJobType = GooglePrivacyDlpV2DataProfileJobConfig::class;
  protected $dataProfileJobDataType = '';
  protected $discoveryConfigType = GooglePrivacyDlpV2DiscoveryConfig::class;
  protected $discoveryConfigDataType = '';
  protected $inspectConfigType = GooglePrivacyDlpV2InspectConfig::class;
  protected $inspectConfigDataType = '';
  
  public $inspectTemplateModifiedTime;
  
  public $inspectTemplateName;

  
  public function setDataProfileJob(GooglePrivacyDlpV2DataProfileJobConfig $dataProfileJob)
  {
    $this->dataProfileJob = $dataProfileJob;
  }
  
  public function getDataProfileJob()
  {
    return $this->dataProfileJob;
  }
  
  public function setDiscoveryConfig(GooglePrivacyDlpV2DiscoveryConfig $discoveryConfig)
  {
    $this->discoveryConfig = $discoveryConfig;
  }
  
  public function getDiscoveryConfig()
  {
    return $this->discoveryConfig;
  }
  
  public function setInspectConfig(GooglePrivacyDlpV2InspectConfig $inspectConfig)
  {
    $this->inspectConfig = $inspectConfig;
  }
  
  public function getInspectConfig()
  {
    return $this->inspectConfig;
  }
  
  public function setInspectTemplateModifiedTime($inspectTemplateModifiedTime)
  {
    $this->inspectTemplateModifiedTime = $inspectTemplateModifiedTime;
  }
  
  public function getInspectTemplateModifiedTime()
  {
    return $this->inspectTemplateModifiedTime;
  }
  
  public function setInspectTemplateName($inspectTemplateName)
  {
    $this->inspectTemplateName = $inspectTemplateName;
  }
  
  public function getInspectTemplateName()
  {
    return $this->inspectTemplateName;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileConfigSnapshot::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileConfigSnapshot');
