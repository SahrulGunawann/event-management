<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RequestedOptions extends \Google\Model
{
  protected $jobConfigType = GooglePrivacyDlpV2InspectJobConfig::class;
  protected $jobConfigDataType = '';
  protected $snapshotInspectTemplateType = GooglePrivacyDlpV2InspectTemplate::class;
  protected $snapshotInspectTemplateDataType = '';

  
  public function setJobConfig(GooglePrivacyDlpV2InspectJobConfig $jobConfig)
  {
    $this->jobConfig = $jobConfig;
  }
  
  public function getJobConfig()
  {
    return $this->jobConfig;
  }
  
  public function setSnapshotInspectTemplate(GooglePrivacyDlpV2InspectTemplate $snapshotInspectTemplate)
  {
    $this->snapshotInspectTemplate = $snapshotInspectTemplate;
  }
  
  public function getSnapshotInspectTemplate()
  {
    return $this->snapshotInspectTemplate;
  }
}


class_alias(GooglePrivacyDlpV2RequestedOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2RequestedOptions');
