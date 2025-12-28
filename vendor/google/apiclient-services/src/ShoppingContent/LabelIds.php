<?php


namespace Google\Service\ShoppingContent;

class LabelIds extends \Google\Collection
{
  protected $collection_key = 'labelIds';
  
  public $labelIds;

  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
}


class_alias(LabelIds::class, 'Google_Service_ShoppingContent_LabelIds');
