<?php


namespace Google\Service\MyBusinessBusinessInformation;

class UriAttributeValue extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(UriAttributeValue::class, 'Google_Service_MyBusinessBusinessInformation_UriAttributeValue');
