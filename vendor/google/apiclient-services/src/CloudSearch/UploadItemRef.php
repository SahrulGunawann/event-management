<?php


namespace Google\Service\CloudSearch;

class UploadItemRef extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(UploadItemRef::class, 'Google_Service_CloudSearch_UploadItemRef');
