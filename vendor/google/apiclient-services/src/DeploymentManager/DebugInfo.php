<?php


namespace Google\Service\DeploymentManager;

class DebugInfo extends \Google\Collection
{
  protected $collection_key = 'stackEntries';
  
  public $detail;
  
  public $stackEntries;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setStackEntries($stackEntries)
  {
    $this->stackEntries = $stackEntries;
  }
  
  public function getStackEntries()
  {
    return $this->stackEntries;
  }
}


class_alias(DebugInfo::class, 'Google_Service_DeploymentManager_DebugInfo');
