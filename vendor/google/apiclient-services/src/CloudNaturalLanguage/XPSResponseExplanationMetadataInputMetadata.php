<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSResponseExplanationMetadataInputMetadata extends \Google\Model
{
  public const MODALITY_MODALITY_UNSPECIFIED = 'MODALITY_UNSPECIFIED';
  public const MODALITY_NUMERIC = 'NUMERIC';
  public const MODALITY_IMAGE = 'IMAGE';
  public const MODALITY_CATEGORICAL = 'CATEGORICAL';
  
  public $inputTensorName;
  
  public $modality;
  protected $visualizationConfigType = XPSVisualization::class;
  protected $visualizationConfigDataType = '';

  
  public function setInputTensorName($inputTensorName)
  {
    $this->inputTensorName = $inputTensorName;
  }
  
  public function getInputTensorName()
  {
    return $this->inputTensorName;
  }
  
  public function setModality($modality)
  {
    $this->modality = $modality;
  }
  
  public function getModality()
  {
    return $this->modality;
  }
  
  public function setVisualizationConfig(XPSVisualization $visualizationConfig)
  {
    $this->visualizationConfig = $visualizationConfig;
  }
  
  public function getVisualizationConfig()
  {
    return $this->visualizationConfig;
  }
}


class_alias(XPSResponseExplanationMetadataInputMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSResponseExplanationMetadataInputMetadata');
