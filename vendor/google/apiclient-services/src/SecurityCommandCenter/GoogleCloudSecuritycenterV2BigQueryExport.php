<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2BigQueryExport extends \Google\Model
{
  
  public $createTime;
  
  public $cryptoKeyName;
  
  public $dataset;
  
  public $description;
  
  public $filter;
  
  public $mostRecentEditor;
  
  public $name;
  
  public $principal;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMostRecentEditor($mostRecentEditor)
  {
    $this->mostRecentEditor = $mostRecentEditor;
  }
  
  public function getMostRecentEditor()
  {
    return $this->mostRecentEditor;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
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


class_alias(GoogleCloudSecuritycenterV2BigQueryExport::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2BigQueryExport');
