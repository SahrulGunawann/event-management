<?php


namespace Google\Service\VMMigrationService;

class ListMigratingVmsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $migratingVmsType = MigratingVm::class;
  protected $migratingVmsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMigratingVms($migratingVms)
  {
    $this->migratingVms = $migratingVms;
  }
  
  public function getMigratingVms()
  {
    return $this->migratingVms;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListMigratingVmsResponse::class, 'Google_Service_VMMigrationService_ListMigratingVmsResponse');
