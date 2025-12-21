<?php


namespace Google\Service\VMwareEngine;

class ListUpgradesResponse extends \Google\Collection
{
  protected $collection_key = 'upgrades';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $upgradesType = Upgrade::class;
  protected $upgradesDataType = 'array';

  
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
  
  public function setUpgrades($upgrades)
  {
    $this->upgrades = $upgrades;
  }
  
  public function getUpgrades()
  {
    return $this->upgrades;
  }
}


class_alias(ListUpgradesResponse::class, 'Google_Service_VMwareEngine_ListUpgradesResponse');
