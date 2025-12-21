<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ChainUri extends \Google\Model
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


class_alias(ChainUri::class, 'Google_Service_MyBusinessBusinessInformation_ChainUri');
