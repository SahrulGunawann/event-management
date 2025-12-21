<?php


namespace Google\Service\Keep;

class Attachment extends \Google\Collection
{
  protected $collection_key = 'mimeType';
  
  public $mimeType;
  
  public $name;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Attachment::class, 'Google_Service_Keep_Attachment');
