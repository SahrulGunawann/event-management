<?php


namespace Google\Service\Directory;

class ListPrintServersResponse extends \Google\Collection
{
  protected $collection_key = 'printServers';
  
  public $nextPageToken;
  protected $printServersType = PrintServer::class;
  protected $printServersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListPrintServersResponse::class, 'Google_Service_Directory_ListPrintServersResponse');
