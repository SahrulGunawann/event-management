<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseApex extends \Google\Model
{
  
  public $apexVersion;
  
  public $ordsVersion;

  
  public function setApexVersion($apexVersion)
  {
    $this->apexVersion = $apexVersion;
  }
  
  public function getApexVersion()
  {
    return $this->apexVersion;
  }
  
  public function setOrdsVersion($ordsVersion)
  {
    $this->ordsVersion = $ordsVersion;
  }
  
  public function getOrdsVersion()
  {
    return $this->ordsVersion;
  }
}


class_alias(AutonomousDatabaseApex::class, 'Google_Service_OracleDatabase_AutonomousDatabaseApex');
