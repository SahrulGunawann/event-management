<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseCharacterSet extends \Google\Model
{
  
  public const CHARACTER_SET_TYPE_CHARACTER_SET_TYPE_UNSPECIFIED = 'CHARACTER_SET_TYPE_UNSPECIFIED';
  
  public const CHARACTER_SET_TYPE_DATABASE = 'DATABASE';
  
  public const CHARACTER_SET_TYPE_NATIONAL = 'NATIONAL';
  
  public $characterSet;
  
  public $characterSetType;
  
  public $name;

  
  public function setCharacterSet($characterSet)
  {
    $this->characterSet = $characterSet;
  }
  
  public function getCharacterSet()
  {
    return $this->characterSet;
  }
  
  public function setCharacterSetType($characterSetType)
  {
    $this->characterSetType = $characterSetType;
  }
  
  public function getCharacterSetType()
  {
    return $this->characterSetType;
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


class_alias(AutonomousDatabaseCharacterSet::class, 'Google_Service_OracleDatabase_AutonomousDatabaseCharacterSet');
