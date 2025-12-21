<?php


namespace Google\Service\DatabaseMigrationService;

class LogFileDirectories extends \Google\Model
{
  
  public $archivedLogDirectory;
  
  public $onlineLogDirectory;

  
  public function setArchivedLogDirectory($archivedLogDirectory)
  {
    $this->archivedLogDirectory = $archivedLogDirectory;
  }
  
  public function getArchivedLogDirectory()
  {
    return $this->archivedLogDirectory;
  }
  
  public function setOnlineLogDirectory($onlineLogDirectory)
  {
    $this->onlineLogDirectory = $onlineLogDirectory;
  }
  
  public function getOnlineLogDirectory()
  {
    return $this->onlineLogDirectory;
  }
}


class_alias(LogFileDirectories::class, 'Google_Service_DatabaseMigrationService_LogFileDirectories');
