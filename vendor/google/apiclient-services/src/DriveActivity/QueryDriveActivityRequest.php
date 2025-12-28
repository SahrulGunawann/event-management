<?php


namespace Google\Service\DriveActivity;

class QueryDriveActivityRequest extends \Google\Model
{
  
  public $ancestorName;
  protected $consolidationStrategyType = ConsolidationStrategy::class;
  protected $consolidationStrategyDataType = '';
  
  public $filter;
  
  public $itemName;
  
  public $pageSize;
  
  public $pageToken;

  
  public function setAncestorName($ancestorName)
  {
    $this->ancestorName = $ancestorName;
  }
  
  public function getAncestorName()
  {
    return $this->ancestorName;
  }
  
  public function setConsolidationStrategy(ConsolidationStrategy $consolidationStrategy)
  {
    $this->consolidationStrategy = $consolidationStrategy;
  }
  
  public function getConsolidationStrategy()
  {
    return $this->consolidationStrategy;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setItemName($itemName)
  {
    $this->itemName = $itemName;
  }
  
  public function getItemName()
  {
    return $this->itemName;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(QueryDriveActivityRequest::class, 'Google_Service_DriveActivity_QueryDriveActivityRequest');
