<?php


namespace Google\Service\Compute;

class UsableSubnetworksAggregatedList extends \Google\Collection
{
  protected $collection_key = 'unreachables';
  
  public $id;
  protected $itemsType = UsableSubnetwork::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  protected $scopedWarningsType = SubnetworksScopedWarning::class;
  protected $scopedWarningsDataType = 'array';
  
  public $selfLink;
  
  public $unreachables;
  protected $warningType = UsableSubnetworksAggregatedListWarning::class;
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
  
  public function setScopedWarnings($scopedWarnings)
  {
    $this->scopedWarnings = $scopedWarnings;
  }
  
  public function getScopedWarnings()
  {
    return $this->scopedWarnings;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUnreachables($unreachables)
  {
    $this->unreachables = $unreachables;
  }
  
  public function getUnreachables()
  {
    return $this->unreachables;
  }
  
  public function setWarning(UsableSubnetworksAggregatedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(UsableSubnetworksAggregatedList::class, 'Google_Service_Compute_UsableSubnetworksAggregatedList');
