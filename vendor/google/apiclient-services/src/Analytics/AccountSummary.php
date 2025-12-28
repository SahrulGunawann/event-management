<?php


namespace Google\Service\Analytics;

class AccountSummary extends \Google\Collection
{
  protected $collection_key = 'webProperties';
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $starred;
  protected $webPropertiesType = WebPropertySummary::class;
  protected $webPropertiesDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStarred($starred)
  {
    $this->starred = $starred;
  }
  
  public function getStarred()
  {
    return $this->starred;
  }
  
  public function setWebProperties($webProperties)
  {
    $this->webProperties = $webProperties;
  }
  
  public function getWebProperties()
  {
    return $this->webProperties;
  }
}


class_alias(AccountSummary::class, 'Google_Service_Analytics_AccountSummary');
