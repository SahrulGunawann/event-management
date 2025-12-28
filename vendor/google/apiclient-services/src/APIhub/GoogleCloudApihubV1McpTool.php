<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1McpTool extends \Google\Model
{
  protected $annotationsType = GoogleCloudApihubV1ToolAnnotations::class;
  protected $annotationsDataType = '';
  
  public $description;
  protected $inputSchemaType = GoogleCloudApihubV1OperationSchema::class;
  protected $inputSchemaDataType = '';
  
  public $name;
  protected $outputSchemaType = GoogleCloudApihubV1OperationSchema::class;
  protected $outputSchemaDataType = '';
  
  public $title;

  
  public function setAnnotations(GoogleCloudApihubV1ToolAnnotations $annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInputSchema(GoogleCloudApihubV1OperationSchema $inputSchema)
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
  
  public function setOutputSchema(GoogleCloudApihubV1OperationSchema $outputSchema)
  {
    $this->outputSchema = $outputSchema;
  }
  
  public function getOutputSchema()
  {
    return $this->outputSchema;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudApihubV1McpTool::class, 'Google_Service_APIhub_GoogleCloudApihubV1McpTool');
