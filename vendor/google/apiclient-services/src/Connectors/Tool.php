<?php


namespace Google\Service\Connectors;

class Tool extends \Google\Collection
{
  protected $collection_key = 'dependsOn';
  protected $annotationsType = ToolAnnotations::class;
  protected $annotationsDataType = '';
  
  public $dependsOn;
  
  public $description;
  protected $inputSchemaType = JsonSchema::class;
  protected $inputSchemaDataType = '';
  
  public $name;
  protected $outputSchemaType = JsonSchema::class;
  protected $outputSchemaDataType = '';

  
  public function setAnnotations(ToolAnnotations $annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setDependsOn($dependsOn)
  {
    $this->dependsOn = $dependsOn;
  }
  
  public function getDependsOn()
  {
    return $this->dependsOn;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInputSchema(JsonSchema $inputSchema)
  {
    $this->inputSchema = $inputSchema;
  }
  
  public function getInputSchema()
  {
    return $this->inputSchema;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputSchema(JsonSchema $outputSchema)
  {
    $this->outputSchema = $outputSchema;
  }
  
  public function getOutputSchema()
  {
    return $this->outputSchema;
  }
}


class_alias(Tool::class, 'Google_Service_Connectors_Tool');
