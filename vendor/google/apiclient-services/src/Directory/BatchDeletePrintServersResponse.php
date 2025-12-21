<?php


namespace Google\Service\Directory;

class BatchDeletePrintServersResponse extends \Google\Collection
{
  protected $collection_key = 'printServerIds';
  protected $failedPrintServersType = PrintServerFailureInfo::class;
  protected $failedPrintServersDataType = 'array';
  
  public $printServerIds;

  
  public function setFailedPrintServers($failedPrintServers)
  {
    $this->failedPrintServers = $failedPrintServers;
  }
  
  public function getFailedPrintServers()
  {
    return $this->failedPrintServers;
  }
  
  public function setPrintServerIds($printServerIds)
  {
    $this->printServerIds = $printServerIds;
  }
  
  public function getPrintServerIds()
  {
    return $this->printServerIds;
  }
}


class_alias(BatchDeletePrintServersResponse::class, 'Google_Service_Directory_BatchDeletePrintServersResponse');
