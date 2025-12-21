<?php


namespace Google\Service\CloudDeploy;

class ListAutomationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $automationsType = Automation::class;
  protected $automationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAutomations($automations)
  {
    $this->automations = $automations;
  }
  
  public function getAutomations()
  {
    return $this->automations;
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


class_alias(ListAutomationsResponse::class, 'Google_Service_CloudDeploy_ListAutomationsResponse');
