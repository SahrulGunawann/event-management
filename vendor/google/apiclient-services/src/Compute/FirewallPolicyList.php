<?php


namespace Google\Service\Compute;

class FirewallPolicyList extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $id;
  protected $itemsType = FirewallPolicy::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  protected $warningType = FirewallPolicyListWarning::class;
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
  
  public function setWarning(FirewallPolicyListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(FirewallPolicyList::class, 'Google_Service_Compute_FirewallPolicyList');
