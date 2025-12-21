<?php


namespace Google\Service\CloudSearch;

class AclFixStatus extends \Google\Collection
{
  protected $collection_key = 'outOfDomainWarningEmailAddress';
  
  public $fixability;
  
  public $fixableEmailAddress;
  
  public $outOfDomainWarningEmailAddress;

  
  public function setFixability($fixability)
  {
    $this->fixability = $fixability;
  }
  
  public function getFixability()
  {
    return $this->fixability;
  }
  
  public function setFixableEmailAddress($fixableEmailAddress)
  {
    $this->fixableEmailAddress = $fixableEmailAddress;
  }
  
  public function getFixableEmailAddress()
  {
    return $this->fixableEmailAddress;
  }
  
  public function setOutOfDomainWarningEmailAddress($outOfDomainWarningEmailAddress)
  {
    $this->outOfDomainWarningEmailAddress = $outOfDomainWarningEmailAddress;
  }
  
  public function getOutOfDomainWarningEmailAddress()
  {
    return $this->outOfDomainWarningEmailAddress;
  }
}


class_alias(AclFixStatus::class, 'Google_Service_CloudSearch_AclFixStatus');
