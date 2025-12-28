<?php


namespace Google\Service\ManagedKafka;

class Context extends \Google\Collection
{
  protected $collection_key = 'subjects';
  
  public $name;
  
  public $subjects;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubjects($subjects)
  {
    $this->subjects = $subjects;
  }
  
  public function getSubjects()
  {
    return $this->subjects;
  }
}


class_alias(Context::class, 'Google_Service_ManagedKafka_Context');
