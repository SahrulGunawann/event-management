<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaRuntimeActionSchema extends \Google\Model
{
  
  public $action;
  
  public $inputSchema;
  
  public $outputSchema;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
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


class_alias(GoogleCloudIntegrationsV1alphaRuntimeActionSchema::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaRuntimeActionSchema');
