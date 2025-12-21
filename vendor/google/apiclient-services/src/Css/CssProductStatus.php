<?php


namespace Google\Service\Css;

class CssProductStatus extends \Google\Collection
{
  protected $collection_key = 'itemLevelIssues';
  
  public $creationDate;
  protected $destinationStatusesType = DestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  
  public $googleExpirationDate;
  protected $itemLevelIssuesType = ItemLevelIssue::class;
  protected $itemLevelIssuesDataType = 'array';
  
  public $lastUpdateDate;

  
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
  
  public function setLastUpdateDate($lastUpdateDate)
  {
    $this->lastUpdateDate = $lastUpdateDate;
  }
  
  public function getLastUpdateDate()
  {
    return $this->lastUpdateDate;
  }
}


class_alias(CssProductStatus::class, 'Google_Service_Css_CssProductStatus');
