<?php


namespace Google\Service\AndroidPublisher;

class DeveloperComment extends \Google\Model
{
  protected $lastModifiedType = Timestamp::class;
  protected $lastModifiedDataType = '';
  
  public $text;

  
  public function setLastModified(Timestamp $lastModified)
  {
    $this->lastModified = $lastModified;
  }
  
  public function getLastModified()
  {
    return $this->lastModified;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(DeveloperComment::class, 'Google_Service_AndroidPublisher_DeveloperComment');
