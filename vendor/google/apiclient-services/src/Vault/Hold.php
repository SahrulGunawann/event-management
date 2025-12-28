<?php


namespace Google\Service\Vault;

class Hold extends \Google\Collection
{
  
  public const CORPUS_CORPUS_TYPE_UNSPECIFIED = 'CORPUS_TYPE_UNSPECIFIED';
  
  public const CORPUS_DRIVE = 'DRIVE';
  
  public const CORPUS_MAIL = 'MAIL';
  
  public const CORPUS_GROUPS = 'GROUPS';
  
  public const CORPUS_HANGOUTS_CHAT = 'HANGOUTS_CHAT';
  
  public const CORPUS_VOICE = 'VOICE';
  
  public const CORPUS_CALENDAR = 'CALENDAR';
  
  public const CORPUS_GEMINI = 'GEMINI';
  protected $collection_key = 'accounts';
  protected $accountsType = HeldAccount::class;
  protected $accountsDataType = 'array';
  
  public $corpus;
  
  public $holdId;
  
  public $name;
  protected $orgUnitType = HeldOrgUnit::class;
  protected $orgUnitDataType = '';
  protected $queryType = CorpusQuery::class;
  protected $queryDataType = '';
  
  public $updateTime;

  
  public function setAccounts($accounts)
  {
    $this->accounts = $accounts;
  }
  
  public function getAccounts()
  {
    return $this->accounts;
  }
  
  public function setCorpus($corpus)
  {
    $this->corpus = $corpus;
  }
  
  public function getCorpus()
  {
    return $this->corpus;
  }
  
  public function setHoldId($holdId)
  {
    $this->holdId = $holdId;
  }
  
  public function getHoldId()
  {
    return $this->holdId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgUnit(HeldOrgUnit $orgUnit)
  {
    $this->orgUnit = $orgUnit;
  }
  
  public function getOrgUnit()
  {
    return $this->orgUnit;
  }
  
  public function setQuery(CorpusQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Hold::class, 'Google_Service_Vault_Hold');
