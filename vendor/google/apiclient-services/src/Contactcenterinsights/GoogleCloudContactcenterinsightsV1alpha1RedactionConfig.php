<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1RedactionConfig extends \Google\Model
{
  
  public $deidentifyTemplate;
  
  public $inspectTemplate;

  
  public function setDeidentifyTemplate($deidentifyTemplate)
  {
    $this->deidentifyTemplate = $deidentifyTemplate;
  }
  
  public function getDeidentifyTemplate()
  {
    return $this->deidentifyTemplate;
  }
  
  public function setInspectTemplate($inspectTemplate)
  {
    $this->inspectTemplate = $inspectTemplate;
  }
  
  public function getInspectTemplate()
  {
    return $this->inspectTemplate;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1RedactionConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1RedactionConfig');
