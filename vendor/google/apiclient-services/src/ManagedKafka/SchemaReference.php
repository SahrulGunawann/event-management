<?php


namespace Google\Service\ManagedKafka;

class SchemaReference extends \Google\Model
{
  
  public $name;
  
  public $subject;
  
  public $version;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SchemaReference::class, 'Google_Service_ManagedKafka_SchemaReference');
