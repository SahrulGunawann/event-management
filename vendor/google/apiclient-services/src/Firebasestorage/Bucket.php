<?php


namespace Google\Service\Firebasestorage;

class Bucket extends \Google\Model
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


class_alias(Bucket::class, 'Google_Service_Firebasestorage_Bucket');
