<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RequestedDeidentifyOptions extends \Google\Model
{
  protected $snapshotDeidentifyTemplateType = GooglePrivacyDlpV2DeidentifyTemplate::class;
  protected $snapshotDeidentifyTemplateDataType = '';
  protected $snapshotImageRedactTemplateType = GooglePrivacyDlpV2DeidentifyTemplate::class;
  protected $snapshotImageRedactTemplateDataType = '';
  protected $snapshotStructuredDeidentifyTemplateType = GooglePrivacyDlpV2DeidentifyTemplate::class;
  protected $snapshotStructuredDeidentifyTemplateDataType = '';

  
  public function setSnapshotDeidentifyTemplate(GooglePrivacyDlpV2DeidentifyTemplate $snapshotDeidentifyTemplate)
  {
    $this->snapshotDeidentifyTemplate = $snapshotDeidentifyTemplate;
  }
  
  public function getSnapshotDeidentifyTemplate()
  {
    return $this->snapshotDeidentifyTemplate;
  }
  
  public function setSnapshotImageRedactTemplate(GooglePrivacyDlpV2DeidentifyTemplate $snapshotImageRedactTemplate)
  {
    $this->snapshotImageRedactTemplate = $snapshotImageRedactTemplate;
  }
  
  public function getSnapshotImageRedactTemplate()
  {
    return $this->snapshotImageRedactTemplate;
  }
  
  public function setSnapshotStructuredDeidentifyTemplate(GooglePrivacyDlpV2DeidentifyTemplate $snapshotStructuredDeidentifyTemplate)
  {
    $this->snapshotStructuredDeidentifyTemplate = $snapshotStructuredDeidentifyTemplate;
  }
  
  public function getSnapshotStructuredDeidentifyTemplate()
  {
    return $this->snapshotStructuredDeidentifyTemplate;
  }
}


class_alias(GooglePrivacyDlpV2RequestedDeidentifyOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2RequestedDeidentifyOptions');
