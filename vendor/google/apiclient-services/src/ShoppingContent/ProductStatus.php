<?php


namespace Google\Service\ShoppingContent;

class ProductStatus extends \Google\Collection
{
  protected $collection_key = 'itemLevelIssues';
  
  public $creationDate;
  protected $destinationStatusesType = ProductStatusDestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  
  public $googleExpirationDate;
  protected $itemLevelIssuesType = ProductStatusItemLevelIssue::class;
  protected $itemLevelIssuesDataType = 'array';
  
  public $kind;
  
  public $lastUpdateDate;
  
  public $link;
  
  public $productId;
  
  public $title;

  
  public function setCreationDate($creationDate)
  {
    $this->creationDate = $creationDate;
  }
  
  public function getCreationDate()
  {
    return $this->creationDate;
  }
  
  public function setDestinationStatuses($destinationStatuses)
  {
    $this->destinationStatuses = $destinationStatuses;
  }
  
  public function getDestinationStatuses()
  {
    return $this->destinationStatuses;
  }
  
  public function setGoogleExpirationDate($googleExpirationDate)
  {
    $this->googleExpirationDate = $googleExpirationDate;
  }
  
  public function getGoogleExpirationDate()
  {
    return $this->googleExpirationDate;
  }
  
  public function setItemLevelIssues($itemLevelIssues)
  {
    $this->itemLevelIssues = $itemLevelIssues;
  }
  
  public function getItemLevelIssues()
  {
    return $this->itemLevelIssues;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastUpdateDate($lastUpdateDate)
  {
    $this->lastUpdateDate = $lastUpdateDate;
  }
  
  public function getLastUpdateDate()
  {
    return $this->lastUpdateDate;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ProductStatus::class, 'Google_Service_ShoppingContent_ProductStatus');
