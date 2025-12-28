<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateInspectTemplateRequest extends \Google\Model
{
  protected $inspectTemplateType = GooglePrivacyDlpV2InspectTemplate::class;
  protected $inspectTemplateDataType = '';
  
  public $locationId;
  
  public $templateId;

  
  public function setInspectTemplate(GooglePrivacyDlpV2InspectTemplate $inspectTemplate)
  {
    $this->inspectTemplate = $inspectTemplate;
  }
  
  public function getInspectTemplate()
  {
    return $this->inspectTemplate;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setTemplateId($templateId)
  {
    $this->templateId = $templateId;
  }
  
  public function getTemplateId()
  {
    return $this->templateId;
  }
}


class_alias(GooglePrivacyDlpV2CreateInspectTemplateRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateInspectTemplateRequest');
