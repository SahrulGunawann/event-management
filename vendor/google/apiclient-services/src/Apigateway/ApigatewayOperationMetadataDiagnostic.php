<?php


namespace Google\Service\Apigateway;

class ApigatewayOperationMetadataDiagnostic extends \Google\Model
{
  
  public $location;
  
  public $message;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(ApigatewayOperationMetadataDiagnostic::class, 'Google_Service_Apigateway_ApigatewayOperationMetadataDiagnostic');
