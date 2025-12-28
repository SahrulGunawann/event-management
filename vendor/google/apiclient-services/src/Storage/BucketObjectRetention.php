<?php


namespace Google\Service\Storage;

class BucketObjectRetention extends \Google\Model
{
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(BucketObjectRetention::class, 'Google_Service_Storage_BucketObjectRetention');
