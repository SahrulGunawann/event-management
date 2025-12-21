<?php


namespace Google\Service\SecurityCommandCenter;

class ListFindingsResult extends \Google\Model
{
  
  public const STATE_CHANGE_UNUSED = 'UNUSED';
  
  public const STATE_CHANGE_CHANGED = 'CHANGED';
  
  public const STATE_CHANGE_UNCHANGED = 'UNCHANGED';
  
  public const STATE_CHANGE_ADDED = 'ADDED';
  
  public const STATE_CHANGE_REMOVED = 'REMOVED';
  protected $findingType = Finding::class;
  protected $findingDataType = '';
  protected $resourceType = SecuritycenterResource::class;
  protected $resourceDataType = '';
  
  public $stateChange;

  
  public function setFinding(Finding $finding)
  {
    $this->finding = $finding;
  }
  
  public function getFinding()
  {
    return $this->finding;
  }
  
  public function setResource(SecuritycenterResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setStateChange($stateChange)
  {
    $this->stateChange = $stateChange;
  }
  
  public function getStateChange()
  {
    return $this->stateChange;
  }
}


class_alias(ListFindingsResult::class, 'Google_Service_SecurityCommandCenter_ListFindingsResult');
