<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSResponseExplanationMetadata extends \Google\Model
{
  protected $inputsType = XPSResponseExplanationMetadataInputMetadata::class;
  protected $inputsDataType = 'map';
  protected $outputsType = XPSResponseExplanationMetadataOutputMetadata::class;
  protected $outputsDataType = 'map';

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
}


class_alias(XPSResponseExplanationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSResponseExplanationMetadata');
