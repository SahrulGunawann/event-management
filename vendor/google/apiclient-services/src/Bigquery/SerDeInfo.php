<?php


namespace Google\Service\Bigquery;

class SerDeInfo extends \Google\Model
{
  
  public $name;
  
  public $parameters;
  
  public $serializationLibrary;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSerializationLibrary($serializationLibrary)
  {
    $this->serializationLibrary = $serializationLibrary;
  }
  
  public function getSerializationLibrary()
  {
    return $this->serializationLibrary;
  }
}


class_alias(SerDeInfo::class, 'Google_Service_Bigquery_SerDeInfo');
