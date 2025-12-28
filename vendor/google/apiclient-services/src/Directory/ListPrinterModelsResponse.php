<?php


namespace Google\Service\Directory;

class ListPrinterModelsResponse extends \Google\Collection
{
  protected $collection_key = 'printerModels';
  
  public $nextPageToken;
  protected $printerModelsType = PrinterModel::class;
  protected $printerModelsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrinterModels($printerModels)
  {
    $this->printerModels = $printerModels;
  }
  
  public function getPrinterModels()
  {
    return $this->printerModels;
  }
}


class_alias(ListPrinterModelsResponse::class, 'Google_Service_Directory_ListPrinterModelsResponse');
