<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptInstancePromptExecution extends \Google\Model
{
  protected $argumentsType = GoogleCloudAiplatformV1SchemaPromptInstanceVariableValue::class;
  protected $argumentsDataType = 'map';

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptInstancePromptExecution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptInstancePromptExecution');
