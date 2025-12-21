<?php


namespace Google\Service\Compute;

class NetworkAttachmentAggregatedList extends \Google\Model
{
  
  public $id;
  protected $itemsType = NetworkAttachmentsScopedList::class;
  protected $itemsDataType = 'map';
  
  public $kind;
  
  public $nextPageToken;
  
  public $selfLink;
  protected $warningType = NetworkAttachmentAggregatedListWarning::class;
  protected $warningDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setWarning(NetworkAttachmentAggregatedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NetworkAttachmentAggregatedList::class, 'Google_Service_Compute_NetworkAttachmentAggregatedList');
