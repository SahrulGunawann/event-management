<?php


namespace Google\Service\OracleDatabase;

class GenerateAutonomousDatabaseWalletResponse extends \Google\Model
{
  
  public $archiveContent;

  
  public function setArchiveContent($archiveContent)
  {
    $this->archiveContent = $archiveContent;
  }
  
  public function getArchiveContent()
  {
    return $this->archiveContent;
  }
}


class_alias(GenerateAutonomousDatabaseWalletResponse::class, 'Google_Service_OracleDatabase_GenerateAutonomousDatabaseWalletResponse');
