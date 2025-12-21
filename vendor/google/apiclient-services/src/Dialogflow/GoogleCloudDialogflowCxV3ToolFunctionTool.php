<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolFunctionTool extends \Google\Model
{
  
  public $inputSchema;
  
  public $outputSchema;

  
  public function setInputSchema($inputSchema)
  {
    $this->inputSchema = $inputSchema;
  }
  
  public function getInputSchema()
  {
    return $this->inputSchema;
  }
  
  public function setOutputSchema($outputSchema)
  {
    $this->outputSchema = $outputSchema;
  }
  
  public function getOutputSchema()
  {
    return $this->outputSchema;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolFunctionTool::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolFunctionTool');
