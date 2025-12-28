<?php


namespace Google\Service\Directory;

class CreatePrintServerRequest extends \Google\Model
{
  
  public $parent;
  protected $printServerType = PrintServer::class;
  protected $printServerDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPrintServer(PrintServer $printServer)
  {
    $this->printServer = $printServer;
  }
  
  public function getPrintServer()
  {
    return $this->printServer;
  }
}


class_alias(CreatePrintServerRequest::class, 'Google_Service_Directory_CreatePrintServerRequest');
