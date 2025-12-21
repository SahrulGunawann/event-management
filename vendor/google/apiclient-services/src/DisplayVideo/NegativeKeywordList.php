<?php


namespace Google\Service\DisplayVideo;

class NegativeKeywordList extends \Google\Model
{
  
  public $advertiserId;
  
  public $displayName;
  
  public $name;
  
  public $negativeKeywordListId;
  
  public $targetedLineItemCount;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNegativeKeywordListId($negativeKeywordListId)
  {
    $this->negativeKeywordListId = $negativeKeywordListId;
  }
  
  public function getNegativeKeywordListId()
  {
    return $this->negativeKeywordListId;
  }
  
  public function setTargetedLineItemCount($targetedLineItemCount)
  {
    $this->targetedLineItemCount = $targetedLineItemCount;
  }
  
  public function getTargetedLineItemCount()
  {
    return $this->targetedLineItemCount;
  }
}


class_alias(NegativeKeywordList::class, 'Google_Service_DisplayVideo_NegativeKeywordList');
