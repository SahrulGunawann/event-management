<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TypeSchemaSchemaReference extends \Google\Model
{
  
  public $schema;
  
  public $tool;

  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setTool($tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
}


class_alias(GoogleCloudDialogflowCxV3TypeSchemaSchemaReference::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TypeSchemaSchemaReference');
