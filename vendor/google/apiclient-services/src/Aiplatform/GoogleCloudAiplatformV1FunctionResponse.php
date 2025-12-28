<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionResponse extends \Google\Collection
{
  protected $collection_key = 'parts';
  
  public $name;
  protected $partsType = GoogleCloudAiplatformV1FunctionResponsePart::class;
  protected $partsDataType = 'array';
  
  public $response;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionResponse');
