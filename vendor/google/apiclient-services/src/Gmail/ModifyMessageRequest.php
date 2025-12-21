<?php


namespace Google\Service\Gmail;

class ModifyMessageRequest extends \Google\Collection
{
  protected $collection_key = 'removeLabelIds';
  
  public $addLabelIds;
  
  public $removeLabelIds;

  
  public function setAddLabelIds($addLabelIds)
  {
    $this->addLabelIds = $addLabelIds;
  }
  
  public function getAddLabelIds()
  {
    return $this->addLabelIds;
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


class_alias(ModifyMessageRequest::class, 'Google_Service_Gmail_ModifyMessageRequest');
