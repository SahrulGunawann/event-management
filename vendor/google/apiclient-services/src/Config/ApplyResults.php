<?php


namespace Google\Service\Config;

class ApplyResults extends \Google\Model
{
  
  public $artifacts;
  
  public $content;
  protected $outputsType = TerraformOutput::class;
  protected $outputsDataType = 'map';

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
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


class_alias(ApplyResults::class, 'Google_Service_Config_ApplyResults');
