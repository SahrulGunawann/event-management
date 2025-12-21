<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAddonSpec extends \Google\Model
{
  
  public $disableGenerativeAnswerAddOn;
  
  public $disableKpiPersonalizationAddOn;
  
  public $disableSemanticAddOn;

  
  public function setDisableGenerativeAnswerAddOn($disableGenerativeAnswerAddOn)
  {
    $this->disableGenerativeAnswerAddOn = $disableGenerativeAnswerAddOn;
  }
  
  public function getDisableGenerativeAnswerAddOn()
  {
    return $this->disableGenerativeAnswerAddOn;
  }
  
  public function setDisableKpiPersonalizationAddOn($disableKpiPersonalizationAddOn)
  {
    $this->disableKpiPersonalizationAddOn = $disableKpiPersonalizationAddOn;
  }
  
  public function getDisableKpiPersonalizationAddOn()
  {
    return $this->disableKpiPersonalizationAddOn;
  }
  
  public function setDisableSemanticAddOn($disableSemanticAddOn)
  {
    $this->disableSemanticAddOn = $disableSemanticAddOn;
  }
  
  public function getDisableSemanticAddOn()
  {
    return $this->disableSemanticAddOn;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAddonSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAddonSpec');
