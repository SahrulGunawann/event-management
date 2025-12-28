<?php


namespace Google\Service\DatabaseMigrationService;

class BinaryLogParser extends \Google\Model
{
  protected $logFileDirectoriesType = LogFileDirectories::class;
  protected $logFileDirectoriesDataType = '';
  protected $oracleAsmLogFileAccessType = OracleAsmLogFileAccess::class;
  protected $oracleAsmLogFileAccessDataType = '';

  
  public function setLogFileDirectories(LogFileDirectories $logFileDirectories)
  {
    $this->logFileDirectories = $logFileDirectories;
  }
  
  public function getLogFileDirectories()
  {
    return $this->logFileDirectories;
  }
  
  public function setOracleAsmLogFileAccess(OracleAsmLogFileAccess $oracleAsmLogFileAccess)
  {
    $this->oracleAsmLogFileAccess = $oracleAsmLogFileAccess;
  }
  
  public function getOracleAsmLogFileAccess()
  {
    return $this->oracleAsmLogFileAccess;
  }
}


class_alias(BinaryLogParser::class, 'Google_Service_DatabaseMigrationService_BinaryLogParser');
