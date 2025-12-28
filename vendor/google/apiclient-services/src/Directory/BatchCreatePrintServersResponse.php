<?php


namespace Google\Service\Directory;

class BatchCreatePrintServersResponse extends \Google\Collection
{
  protected $collection_key = 'printServers';
  protected $failuresType = PrintServerFailureInfo::class;
  protected $failuresDataType = 'array';
  protected $printServersType = PrintServer::class;
  protected $printServersDataType = 'array';

  
  public function setFailures($failures)
  {
    $this->failures = $failures;
  }
  
  public function getFailures()
  {
    return $this->failures;
  }
  
  public function setPrintServers($printServers)
  {
    $this->printServers = $printServers;
  }
  
  public function getPrintServers()
  {
    return $this->printServers;
  }
}


class_alias(BatchCreatePrintServersResponse::class, 'Google_Service_Directory_BatchCreatePrintServersResponse');
