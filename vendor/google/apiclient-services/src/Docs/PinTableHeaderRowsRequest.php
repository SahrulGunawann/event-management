<?php


namespace Google\Service\Docs;

class PinTableHeaderRowsRequest extends \Google\Model
{
  
  public $pinnedHeaderRowsCount;
  protected $tableStartLocationType = Location::class;
  protected $tableStartLocationDataType = '';

  
  public function setPinnedHeaderRowsCount($pinnedHeaderRowsCount)
  {
    $this->pinnedHeaderRowsCount = $pinnedHeaderRowsCount;
  }
  
  public function getPinnedHeaderRowsCount()
  {
    return $this->pinnedHeaderRowsCount;
  }
  
  public function setTableStartLocation(Location $tableStartLocation)
  {
    $this->tableStartLocation = $tableStartLocation;
  }
  
  public function getTableStartLocation()
  {
    return $this->tableStartLocation;
  }
}


class_alias(PinTableHeaderRowsRequest::class, 'Google_Service_Docs_PinTableHeaderRowsRequest');
