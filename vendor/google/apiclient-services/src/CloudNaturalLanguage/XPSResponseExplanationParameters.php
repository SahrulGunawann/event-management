<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSResponseExplanationParameters extends \Google\Model
{
  protected $integratedGradientsAttributionType = XPSIntegratedGradientsAttribution::class;
  protected $integratedGradientsAttributionDataType = '';
  protected $xraiAttributionType = XPSXraiAttribution::class;
  protected $xraiAttributionDataType = '';

  
  public function setIntegratedGradientsAttribution(XPSIntegratedGradientsAttribution $integratedGradientsAttribution)
  {
    $this->integratedGradientsAttribution = $integratedGradientsAttribution;
  }
  
  public function getIntegratedGradientsAttribution()
  {
    return $this->integratedGradientsAttribution;
  }
  
  public function setXraiAttribution(XPSXraiAttribution $xraiAttribution)
  {
    $this->xraiAttribution = $xraiAttribution;
  }
  
  public function getXraiAttribution()
  {
    return $this->xraiAttribution;
  }
}


class_alias(XPSResponseExplanationParameters::class, 'Google_Service_CloudNaturalLanguage_XPSResponseExplanationParameters');
