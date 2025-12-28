<?php


namespace Google\Service\Dataflow;

class TemplateMetadata extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $defaultStreamingMode;
  
  public $description;
  
  public $name;
  protected $parametersType = ParameterMetadata::class;
  protected $parametersDataType = 'array';
  
  public $streaming;
  
  public $supportsAtLeastOnce;
  
  public $supportsExactlyOnce;
  
  public $yamlDefinition;

  
  public function setDefaultStreamingMode($defaultStreamingMode)
  {
    $this->defaultStreamingMode = $defaultStreamingMode;
  }
  
  public function getDefaultStreamingMode()
  {
    return $this->defaultStreamingMode;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setStreaming($streaming)
  {
    $this->streaming = $streaming;
  }
  
  public function getStreaming()
  {
    return $this->streaming;
  }
  
  public function setSupportsAtLeastOnce($supportsAtLeastOnce)
  {
    $this->supportsAtLeastOnce = $supportsAtLeastOnce;
  }
  
  public function getSupportsAtLeastOnce()
  {
    return $this->supportsAtLeastOnce;
  }
  
  public function setSupportsExactlyOnce($supportsExactlyOnce)
  {
    $this->supportsExactlyOnce = $supportsExactlyOnce;
  }
  
  public function getSupportsExactlyOnce()
  {
    return $this->supportsExactlyOnce;
  }
  
  public function setYamlDefinition($yamlDefinition)
  {
    $this->yamlDefinition = $yamlDefinition;
  }
  
  public function getYamlDefinition()
  {
    return $this->yamlDefinition;
  }
}


class_alias(TemplateMetadata::class, 'Google_Service_Dataflow_TemplateMetadata');
