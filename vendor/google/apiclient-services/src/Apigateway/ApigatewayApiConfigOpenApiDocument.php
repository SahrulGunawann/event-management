<?php


namespace Google\Service\Apigateway;

class ApigatewayApiConfigOpenApiDocument extends \Google\Model
{
  protected $documentType = ApigatewayApiConfigFile::class;
  protected $documentDataType = '';

  
  public function setDocument(ApigatewayApiConfigFile $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
}


class_alias(ApigatewayApiConfigOpenApiDocument::class, 'Google_Service_Apigateway_ApigatewayApiConfigOpenApiDocument');
