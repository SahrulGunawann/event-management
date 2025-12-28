<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSResponseExplanationMetadataOutputMetadata extends \Google\Model
{
  
  public $outputTensorName;

  
  public function setOutputTensorName($outputTensorName)
  {
    $this->outputTensorName = $outputTensorName;
  }
  
  public function getOutputTensorName()
  {
    return $this->outputTensorName;
  }
}


class_alias(XPSResponseExplanationMetadataOutputMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSResponseExplanationMetadataOutputMetadata');
