<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionDeclaration extends \Google\Model
{
  
  public $description;
  
  public $name;
  protected $parametersType = GoogleCloudAiplatformV1Schema::class;
  protected $parametersDataType = '';
  
  public $parametersJsonSchema;
  protected $responseType = GoogleCloudAiplatformV1Schema::class;
  protected $responseDataType = '';
  
  public $responseJsonSchema;

  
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
  
  public function setParameters(GoogleCloudAiplatformV1Schema $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setParametersJsonSchema($parametersJsonSchema)
  {
    $this->parametersJsonSchema = $parametersJsonSchema;
  }
  
  public function getParametersJsonSchema()
  {
    return $this->parametersJsonSchema;
  }
  
  public function setResponse(GoogleCloudAiplatformV1Schema $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
  
  public function setResponseJsonSchema($responseJsonSchema)
  {
    $this->responseJsonSchema = $responseJsonSchema;
  }
  
  public function getResponseJsonSchema()
  {
    return $this->responseJsonSchema;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionDeclaration::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionDeclaration');
