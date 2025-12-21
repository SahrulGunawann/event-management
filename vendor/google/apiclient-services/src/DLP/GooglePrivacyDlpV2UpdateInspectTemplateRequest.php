<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UpdateInspectTemplateRequest extends \Google\Model
{
  protected $inspectTemplateType = GooglePrivacyDlpV2InspectTemplate::class;
  protected $inspectTemplateDataType = '';
  
  public $updateMask;

  
  public function setInspectTemplate(GooglePrivacyDlpV2InspectTemplate $inspectTemplate)
  {
    $this->inspectTemplate = $inspectTemplate;
  }
  
  public function getInspectTemplate()
  {
    return $this->inspectTemplate;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GooglePrivacyDlpV2UpdateInspectTemplateRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2UpdateInspectTemplateRequest');
