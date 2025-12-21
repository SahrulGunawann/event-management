<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ReidentifyContentRequest extends \Google\Model
{
  protected $inspectConfigType = GooglePrivacyDlpV2InspectConfig::class;
  protected $inspectConfigDataType = '';
  
  public $inspectTemplateName;
  protected $itemType = GooglePrivacyDlpV2ContentItem::class;
  protected $itemDataType = '';
  
  public $locationId;
  protected $reidentifyConfigType = GooglePrivacyDlpV2DeidentifyConfig::class;
  protected $reidentifyConfigDataType = '';
  
  public $reidentifyTemplateName;

  
  public function setInspectConfig(GooglePrivacyDlpV2InspectConfig $inspectConfig)
  {
    $this->inspectConfig = $inspectConfig;
  }
  
  public function getInspectConfig()
  {
    return $this->inspectConfig;
  }
  
  public function setInspectTemplateName($inspectTemplateName)
  {
    $this->inspectTemplateName = $inspectTemplateName;
  }
  
  public function getInspectTemplateName()
  {
    return $this->inspectTemplateName;
  }
  
  public function setItem(GooglePrivacyDlpV2ContentItem $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setReidentifyConfig(GooglePrivacyDlpV2DeidentifyConfig $reidentifyConfig)
  {
    $this->reidentifyConfig = $reidentifyConfig;
  }
  
  public function getReidentifyConfig()
  {
    return $this->reidentifyConfig;
  }
  
  public function setReidentifyTemplateName($reidentifyTemplateName)
  {
    $this->reidentifyTemplateName = $reidentifyTemplateName;
  }
  
  public function getReidentifyTemplateName()
  {
    return $this->reidentifyTemplateName;
  }
}


class_alias(GooglePrivacyDlpV2ReidentifyContentRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2ReidentifyContentRequest');
