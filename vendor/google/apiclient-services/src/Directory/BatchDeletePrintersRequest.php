<?php


namespace Google\Service\Directory;

class BatchDeletePrintersRequest extends \Google\Collection
{
  protected $collection_key = 'printerIds';
  
  public $printerIds;

  
  public function setPrinterIds($printerIds)
  {
    $this->printerIds = $printerIds;
  }
  
  public function getPrinterIds()
  {
    return $this->printerIds;
  }
}


class_alias(BatchDeletePrintersRequest::class, 'Google_Service_Directory_BatchDeletePrintersRequest');
