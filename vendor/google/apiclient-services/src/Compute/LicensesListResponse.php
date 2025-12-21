<?php


namespace Google\Service\Compute;

class LicensesListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $id;
  protected $itemsType = License::class;
  protected $itemsDataType = 'array';
  
  public $nextPageToken;
  
  public $selfLink;
  protected $warningType = LicensesListResponseWarning::class;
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
  
  public function setWarning(LicensesListResponseWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(LicensesListResponse::class, 'Google_Service_Compute_LicensesListResponse');
