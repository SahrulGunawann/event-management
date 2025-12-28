<?php


namespace Google\Service\BinaryAuthorization;

class ImageAllowlist extends \Google\Collection
{
  protected $collection_key = 'allowPattern';
  
  public $allowPattern;

  
  public function setAllowPattern($allowPattern)
  {
    $this->allowPattern = $allowPattern;
  }
  
  public function getAllowPattern()
  {
    return $this->allowPattern;
  }
}


class_alias(ImageAllowlist::class, 'Google_Service_BinaryAuthorization_ImageAllowlist');
