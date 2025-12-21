<?php


namespace Google\Service\Gmail;

class FilterAction extends \Google\Collection
{
  protected $collection_key = 'removeLabelIds';
  
  public $addLabelIds;
  
  public $forward;
  
  public $removeLabelIds;

  
  public function setAddLabelIds($addLabelIds)
  {
    $this->addLabelIds = $addLabelIds;
  }
  
  public function getAddLabelIds()
  {
    return $this->addLabelIds;
  }
  
  public function setForward($forward)
  {
    $this->forward = $forward;
  }
  
  public function getForward()
  {
    return $this->forward;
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


class_alias(FilterAction::class, 'Google_Service_Gmail_FilterAction');
