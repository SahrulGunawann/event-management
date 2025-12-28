<?php


namespace Google\Service\Directory;

class BatchCreatePrintersResponse extends \Google\Collection
{
  protected $collection_key = 'printers';
  protected $failuresType = FailureInfo::class;
  protected $failuresDataType = 'array';
  protected $printersType = Printer::class;
  protected $printersDataType = 'array';

  
  public function setFailures($failures)
  {
    $this->failures = $failures;
  }
  
  public function getFailures()
  {
    return $this->failures;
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


class_alias(BatchCreatePrintersResponse::class, 'Google_Service_Directory_BatchCreatePrintersResponse');
