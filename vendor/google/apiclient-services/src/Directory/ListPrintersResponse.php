<?php


namespace Google\Service\Directory;

class ListPrintersResponse extends \Google\Collection
{
  protected $collection_key = 'printers';
  
  public $nextPageToken;
  protected $printersType = Printer::class;
  protected $printersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrinters($printers)
  {
    $this->printers = $printers;
  }
  
  public function getPrinters()
  {
    return $this->printers;
  }
}


class_alias(ListPrintersResponse::class, 'Google_Service_Directory_ListPrintersResponse');
