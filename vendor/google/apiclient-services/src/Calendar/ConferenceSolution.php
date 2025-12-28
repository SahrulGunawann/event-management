<?php


namespace Google\Service\Calendar;

class ConferenceSolution extends \Google\Model
{
  
  public $iconUri;
  protected $keyType = ConferenceSolutionKey::class;
  protected $keyDataType = '';
  
  public $name;

  
  public function setIconUri($iconUri)
  {
    $this->iconUri = $iconUri;
  }
  
  public function getIconUri()
  {
    return $this->iconUri;
  }
  
  public function setKey(ConferenceSolutionKey $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(ConferenceSolution::class, 'Google_Service_Calendar_ConferenceSolution');
