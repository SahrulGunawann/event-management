<?php


namespace Google\Service\Directory;

class BatchDeletePrintersResponse extends \Google\Collection
{
  protected $collection_key = 'printerIds';
  protected $failedPrintersType = FailureInfo::class;
  protected $failedPrintersDataType = 'array';
  
  public $printerIds;

  
  public function setFailedPrinters($failedPrinters)
  {
    $this->failedPrinters = $failedPrinters;
  }
  
  public function getFailedPrinters()
  {
    return $this->failedPrinters;
  }
  
  public function setPrinterIds($printerIds)
  {
    $this->printerIds = $printerIds;
  }
  
  public function getPrinterIds()
  {
    return $this->printerIds;
  }
}


class_alias(BatchDeletePrintersResponse::class, 'Google_Service_Directory_BatchDeletePrintersResponse');
