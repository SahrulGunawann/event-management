<?php


namespace Google\Service\DatabaseMigrationService;

class OracleSourceConfig extends \Google\Model
{
  protected $binaryLogParserType = BinaryLogParser::class;
  protected $binaryLogParserDataType = '';
  
  public $cdcStartPosition;
  protected $logMinerType = LogMiner::class;
  protected $logMinerDataType = '';
  
  public $maxConcurrentCdcConnections;
  
  public $maxConcurrentFullDumpConnections;
  
  public $skipFullDump;

  
  public function setBinaryLogParser(BinaryLogParser $binaryLogParser)
  {
    $this->binaryLogParser = $binaryLogParser;
  }
  
  public function getBinaryLogParser()
  {
    return $this->binaryLogParser;
  }
  
  public function setCdcStartPosition($cdcStartPosition)
  {
    $this->cdcStartPosition = $cdcStartPosition;
  }
  
  public function getCdcStartPosition()
  {
    return $this->cdcStartPosition;
  }
  
  public function setLogMiner(LogMiner $logMiner)
  {
    $this->logMiner = $logMiner;
  }
  
  public function getLogMiner()
  {
    return $this->logMiner;
  }
  
  public function setMaxConcurrentCdcConnections($maxConcurrentCdcConnections)
  {
    $this->maxConcurrentCdcConnections = $maxConcurrentCdcConnections;
  }
  
  public function getMaxConcurrentCdcConnections()
  {
    return $this->maxConcurrentCdcConnections;
  }
  
  public function setMaxConcurrentFullDumpConnections($maxConcurrentFullDumpConnections)
  {
    $this->maxConcurrentFullDumpConnections = $maxConcurrentFullDumpConnections;
  }
  
  public function getMaxConcurrentFullDumpConnections()
  {
    return $this->maxConcurrentFullDumpConnections;
  }
  
  public function setSkipFullDump($skipFullDump)
  {
    $this->skipFullDump = $skipFullDump;
  }
  
  public function getSkipFullDump()
  {
    return $this->skipFullDump;
  }
}


class_alias(OracleSourceConfig::class, 'Google_Service_DatabaseMigrationService_OracleSourceConfig');
