<?php


namespace Google\Service\CloudSearch;

class DataSourceIndexStats extends \Google\Collection
{
  protected $collection_key = 'itemCountByStatus';
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $itemCountByStatusType = ItemCountByStatus::class;
  protected $itemCountByStatusDataType = 'array';

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setItemCountByStatus($itemCountByStatus)
  {
    $this->itemCountByStatus = $itemCountByStatus;
  }
  
  public function getItemCountByStatus()
  {
    return $this->itemCountByStatus;
  }
}


class_alias(DataSourceIndexStats::class, 'Google_Service_CloudSearch_DataSourceIndexStats');
