<?php


namespace Google\Service\Directory;

class UserAbout extends \Google\Model
{
  
  public $contentType;
  
  public $value;

  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(UserAbout::class, 'Google_Service_Directory_UserAbout');
