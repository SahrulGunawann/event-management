<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSResponseExplanationSpec extends \Google\Model
{
  
  public $explanationType;
  protected $metadataType = XPSResponseExplanationMetadata::class;
  protected $metadataDataType = '';
  protected $parametersType = XPSResponseExplanationParameters::class;
  protected $parametersDataType = '';

  
  public function setExplanationType($explanationType)
  {
    $this->explanationType = $explanationType;
  }
  
  public function getExplanationType()
  {
    return $this->explanationType;
  }
  
  public function setMetadata(XPSResponseExplanationMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setParameters(XPSResponseExplanationParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(XPSResponseExplanationSpec::class, 'Google_Service_CloudNaturalLanguage_XPSResponseExplanationSpec');
