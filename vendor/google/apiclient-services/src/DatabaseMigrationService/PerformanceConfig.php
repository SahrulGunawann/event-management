<?php


namespace Google\Service\DatabaseMigrationService;

class PerformanceConfig extends \Google\Model
{
  
  public const DUMP_PARALLEL_LEVEL_DUMP_PARALLEL_LEVEL_UNSPECIFIED = 'DUMP_PARALLEL_LEVEL_UNSPECIFIED';
  
  public const DUMP_PARALLEL_LEVEL_MIN = 'MIN';
  
  public const DUMP_PARALLEL_LEVEL_OPTIMAL = 'OPTIMAL';
  
  public const DUMP_PARALLEL_LEVEL_MAX = 'MAX';
  
  public $dumpParallelLevel;

  
  public function setDumpParallelLevel($dumpParallelLevel)
  {
    $this->dumpParallelLevel = $dumpParallelLevel;
  }
  
  public function getDumpParallelLevel()
  {
    return $this->dumpParallelLevel;
  }
}


class_alias(PerformanceConfig::class, 'Google_Service_DatabaseMigrationService_PerformanceConfig');
