<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseBackup extends \Google\Model
{
  
  public $autonomousDatabase;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $propertiesType = AutonomousDatabaseBackupProperties::class;
  protected $propertiesDataType = '';

  
  public function setAutonomousDatabase($autonomousDatabase)
  {
    $this->autonomousDatabase = $autonomousDatabase;
  }
  
  public function getAutonomousDatabase()
  {
    return $this->autonomousDatabase;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(AutonomousDatabaseBackupProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(AutonomousDatabaseBackup::class, 'Google_Service_OracleDatabase_AutonomousDatabaseBackup');
