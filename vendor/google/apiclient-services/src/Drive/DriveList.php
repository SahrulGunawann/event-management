<?php


namespace Google\Service\Drive;

class DriveList extends \Google\Collection
{
  protected $collection_key = 'drives';
  protected $drivesType = Drive::class;
  protected $drivesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setDrives($drives)
  {
    $this->drives = $drives;
  }
  
  public function getDrives()
  {
    return $this->drives;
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
}


class_alias(DriveList::class, 'Google_Service_Drive_DriveList');
