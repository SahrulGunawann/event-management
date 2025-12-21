<?php


namespace Google\Service\VMwareEngine;

class ListExternalAccessRulesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $externalAccessRulesType = ExternalAccessRule::class;
  protected $externalAccessRulesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setExternalAccessRules($externalAccessRules)
  {
    $this->externalAccessRules = $externalAccessRules;
  }
  
  public function getExternalAccessRules()
  {
    return $this->externalAccessRules;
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


class_alias(ListExternalAccessRulesResponse::class, 'Google_Service_VMwareEngine_ListExternalAccessRulesResponse');
