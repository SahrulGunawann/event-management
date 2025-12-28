<?php


namespace Google\Service\Css;

class UpdateAccountLabelsRequest extends \Google\Collection
{
  protected $collection_key = 'labelIds';
  
  public $labelIds;
  
  public $parent;

  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(UpdateAccountLabelsRequest::class, 'Google_Service_Css_UpdateAccountLabelsRequest');
