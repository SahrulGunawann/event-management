<?php


namespace Google\Service\WorkspaceEvents;

class HTTPAuthSecurityScheme extends \Google\Model
{
  
  public $bearerFormat;
  
  public $description;
  
  public $scheme;

  
  public function setBearerFormat($bearerFormat)
  {
    $this->bearerFormat = $bearerFormat;
  }
  
  public function getBearerFormat()
  {
    return $this->bearerFormat;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setScheme($scheme)
  {
    $this->scheme = $scheme;
  }
  
  public function getScheme()
  {
    return $this->scheme;
  }
}


class_alias(HTTPAuthSecurityScheme::class, 'Google_Service_WorkspaceEvents_HTTPAuthSecurityScheme');
