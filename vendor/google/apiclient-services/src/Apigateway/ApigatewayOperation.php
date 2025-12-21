<?php


namespace Google\Service\Apigateway;

class ApigatewayOperation extends \Google\Model
{
  
  public $done;
  protected $errorType = ApigatewayStatus::class;
  protected $errorDataType = '';
  
  public $metadata;
  
  public $name;
  
  public $response;

  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setError(ApigatewayStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(ApigatewayOperation::class, 'Google_Service_Apigateway_ApigatewayOperation');
