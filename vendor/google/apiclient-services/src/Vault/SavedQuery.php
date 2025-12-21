<?php


namespace Google\Service\Vault;

class SavedQuery extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $matterId;
  protected $queryType = Query::class;
  protected $queryDataType = '';
  
  public $savedQueryId;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMatterId($matterId)
  {
    $this->matterId = $matterId;
  }
  
  public function getMatterId()
  {
    return $this->matterId;
  }
  
  public function setQuery(Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSavedQueryId($savedQueryId)
  {
    $this->savedQueryId = $savedQueryId;
  }
  
  public function getSavedQueryId()
  {
    return $this->savedQueryId;
  }
}


class_alias(SavedQuery::class, 'Google_Service_Vault_SavedQuery');
