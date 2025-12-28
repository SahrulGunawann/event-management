<?php


namespace Google\Service\Vault;

class HeldGroupsQuery extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;
  
  public $terms;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
}


class_alias(HeldGroupsQuery::class, 'Google_Service_Vault_HeldGroupsQuery');
