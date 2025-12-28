<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class MediaPlanner extends \Google\Collection
{
  protected $collection_key = 'ancestorNames';
  
  public $accountId;
  
  public $ancestorNames;
  
  public $displayName;
  
  public $name;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAncestorNames($ancestorNames)
  {
    $this->ancestorNames = $ancestorNames;
  }
  
  public function getAncestorNames()
  {
    return $this->ancestorNames;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(MediaPlanner::class, 'Google_Service_AuthorizedBuyersMarketplace_MediaPlanner');
