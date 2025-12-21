<?php


namespace Google\Service\MigrationCenterAPI;

class PostgreSqlExtension extends \Google\Model
{
  
  public $extension;
  
  public $version;

  
  public function setExtension($extension)
  {
    $this->extension = $extension;
  }
  
  public function getExtension()
  {
    return $this->extension;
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


class_alias(PostgreSqlExtension::class, 'Google_Service_MigrationCenterAPI_PostgreSqlExtension');
