<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DatabaseResourceRegex extends \Google\Model
{
  
  public $databaseRegex;
  
  public $databaseResourceNameRegex;
  
  public $instanceRegex;
  
  public $projectIdRegex;

  
  public function setDatabaseRegex($databaseRegex)
  {
    $this->databaseRegex = $databaseRegex;
  }
  
  public function getDatabaseRegex()
  {
    return $this->databaseRegex;
  }
  
  public function setDatabaseResourceNameRegex($databaseResourceNameRegex)
  {
    $this->databaseResourceNameRegex = $databaseResourceNameRegex;
  }
  
  public function getDatabaseResourceNameRegex()
  {
    return $this->databaseResourceNameRegex;
  }
  
  public function setInstanceRegex($instanceRegex)
  {
    $this->instanceRegex = $instanceRegex;
  }
  
  public function getInstanceRegex()
  {
    return $this->instanceRegex;
  }
  
  public function setProjectIdRegex($projectIdRegex)
  {
    $this->projectIdRegex = $projectIdRegex;
  }
  
  public function getProjectIdRegex()
  {
    return $this->projectIdRegex;
  }
}


class_alias(GooglePrivacyDlpV2DatabaseResourceRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2DatabaseResourceRegex');
