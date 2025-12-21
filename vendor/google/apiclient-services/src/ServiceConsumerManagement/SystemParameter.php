<?php


namespace Google\Service\ServiceConsumerManagement;

class SystemParameter extends \Google\Model
{
  
  public $httpHeader;
  
  public $name;
  
  public $urlQueryParameter;

  
  public function setHttpHeader($httpHeader)
  {
    $this->httpHeader = $httpHeader;
  }
  
  public function getHttpHeader()
  {
    return $this->httpHeader;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUrlQueryParameter($urlQueryParameter)
  {
    $this->urlQueryParameter = $urlQueryParameter;
  }
  
  public function getUrlQueryParameter()
  {
    return $this->urlQueryParameter;
  }
}


class_alias(SystemParameter::class, 'Google_Service_ServiceConsumerManagement_SystemParameter');
