<?php


namespace Google\Service\DatabaseMigrationService;

class DumpFlags extends \Google\Collection
{
  protected $collection_key = 'dumpFlags';
  protected $dumpFlagsType = DumpFlag::class;
  protected $dumpFlagsDataType = 'array';

  
  public function setDumpFlags($dumpFlags)
  {
    $this->dumpFlags = $dumpFlags;
  }
  
  public function getDumpFlags()
  {
    return $this->dumpFlags;
  }
}


class_alias(DumpFlags::class, 'Google_Service_DatabaseMigrationService_DumpFlags');
