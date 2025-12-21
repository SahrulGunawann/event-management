<?php


namespace Google\Service\Directory;

class BatchDeletePrintServersRequest extends \Google\Collection
{
  protected $collection_key = 'printServerIds';
  
  public $printServerIds;

  
  public function setPrintServerIds($printServerIds)
  {
    $this->printServerIds = $printServerIds;
  }
  
  public function getPrintServerIds()
  {
    return $this->printServerIds;
  }
}


class_alias(BatchDeletePrintServersRequest::class, 'Google_Service_Directory_BatchDeletePrintServersRequest');
