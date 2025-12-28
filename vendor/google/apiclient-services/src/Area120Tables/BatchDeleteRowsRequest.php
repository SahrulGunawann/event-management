<?php


namespace Google\Service\Area120Tables;

class BatchDeleteRowsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(BatchDeleteRowsRequest::class, 'Google_Service_Area120Tables_BatchDeleteRowsRequest');
