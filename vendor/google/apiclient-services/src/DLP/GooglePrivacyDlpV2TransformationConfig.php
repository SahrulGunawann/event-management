<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationConfig extends \Google\Model
{
  
  public $deidentifyTemplate;
  
  public $imageRedactTemplate;
  
  public $structuredDeidentifyTemplate;

  
  public function setDeidentifyTemplate($deidentifyTemplate)
  {
    $this->deidentifyTemplate = $deidentifyTemplate;
  }
  
  public function getDeidentifyTemplate()
  {
    return $this->deidentifyTemplate;
  }
  
  public function setImageRedactTemplate($imageRedactTemplate)
  {
    $this->imageRedactTemplate = $imageRedactTemplate;
  }
  
  public function getImageRedactTemplate()
  {
    return $this->imageRedactTemplate;
  }
  
  public function setStructuredDeidentifyTemplate($structuredDeidentifyTemplate)
  {
    $this->structuredDeidentifyTemplate = $structuredDeidentifyTemplate;
  }
  
  public function getStructuredDeidentifyTemplate()
  {
    return $this->structuredDeidentifyTemplate;
  }
}


class_alias(GooglePrivacyDlpV2TransformationConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationConfig');
