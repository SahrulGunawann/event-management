<?php


namespace Google\Service\Gmail;

class BatchModifyMessagesRequest extends \Google\Collection
{
  protected $collection_key = 'removeLabelIds';
  
  public $addLabelIds;
  
  public $ids;
  
  public $removeLabelIds;

  
  public function setAddLabelIds($addLabelIds)
  {
    $this->addLabelIds = $addLabelIds;
  }
  
  public function getAddLabelIds()
  {
    return $this->addLabelIds;
  }
  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
  
  public function setRemoveLabelIds($removeLabelIds)
  {
    $this->removeLabelIds = $removeLabelIds;
  }
  
  public function getRemoveLabelIds()
  {
    return $this->removeLabelIds;
  }
}


class_alias(BatchModifyMessagesRequest::class, 'Google_Service_Gmail_BatchModifyMessagesRequest');
