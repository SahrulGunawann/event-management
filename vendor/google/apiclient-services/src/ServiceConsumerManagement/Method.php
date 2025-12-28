<?php


namespace Google\Service\ServiceConsumerManagement;

class Method extends \Google\Collection
{
  
  public const SYNTAX_SYNTAX_PROTO2 = 'SYNTAX_PROTO2';
  
  public const SYNTAX_SYNTAX_PROTO3 = 'SYNTAX_PROTO3';
  
  public const SYNTAX_SYNTAX_EDITIONS = 'SYNTAX_EDITIONS';
  protected $collection_key = 'options';
  
  public $edition;
  
  public $name;
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';
  
  public $requestStreaming;
  
  public $requestTypeUrl;
  
  public $responseStreaming;
  
  public $responseTypeUrl;
  
  public $syntax;

  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setRequestStreaming($requestStreaming)
  {
    $this->requestStreaming = $requestStreaming;
  }
  
  public function getRequestStreaming()
  {
    return $this->requestStreaming;
  }
  
  public function setRequestTypeUrl($requestTypeUrl)
  {
    $this->requestTypeUrl = $requestTypeUrl;
  }
  
  public function getRequestTypeUrl()
  {
    return $this->requestTypeUrl;
  }
  
  public function setResponseStreaming($responseStreaming)
  {
    $this->responseStreaming = $responseStreaming;
  }
  
  public function getResponseStreaming()
  {
    return $this->responseStreaming;
  }
  
  public function setResponseTypeUrl($responseTypeUrl)
  {
    $this->responseTypeUrl = $responseTypeUrl;
  }
  
  public function getResponseTypeUrl()
  {
    return $this->responseTypeUrl;
  }
  
  public function setSyntax($syntax)
  {
    $this->syntax = $syntax;
  }
  
  public function getSyntax()
  {
    return $this->syntax;
  }
}


class_alias(Method::class, 'Google_Service_ServiceConsumerManagement_Method');
