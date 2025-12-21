<?php


namespace Google\Service\Sheets;

class BatchClearValuesRequest extends \Google\Collection
{
  protected $collection_key = 'ranges';
  
  public $ranges;

  
  public function setRanges($ranges)
  {
    $this->ranges = $ranges;
  }
  
  public function getRanges()
  {
    return $this->ranges;
  }
}


class_alias(BatchClearValuesRequest::class, 'Google_Service_Sheets_BatchClearValuesRequest');
