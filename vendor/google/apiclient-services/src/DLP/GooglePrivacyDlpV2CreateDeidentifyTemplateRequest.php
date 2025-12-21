<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateDeidentifyTemplateRequest extends \Google\Model
{
  protected $deidentifyTemplateType = GooglePrivacyDlpV2DeidentifyTemplate::class;
  protected $deidentifyTemplateDataType = '';
  
  public $locationId;
  
  public $templateId;

  
  public function setDeidentifyTemplate(GooglePrivacyDlpV2DeidentifyTemplate $deidentifyTemplate)
  {
    $this->deidentifyTemplate = $deidentifyTemplate;
  }
  
  public function getDeidentifyTemplate()
  {
    return $this->deidentifyTemplate;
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


class_alias(GooglePrivacyDlpV2CreateDeidentifyTemplateRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateDeidentifyTemplateRequest');
