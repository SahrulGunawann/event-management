<?php


namespace Google\Service\Gmail;

class BatchDeleteMessagesRequest extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(BatchDeleteMessagesRequest::class, 'Google_Service_Gmail_BatchDeleteMessagesRequest');
