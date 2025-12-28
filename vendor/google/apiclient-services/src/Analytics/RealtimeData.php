<?php


namespace Google\Service\Analytics;

class RealtimeData extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $columnHeadersType = RealtimeDataColumnHeaders::class;
  protected $columnHeadersDataType = 'array';
  
  public $id;
  
  public $kind;
  protected $profileInfoType = RealtimeDataProfileInfo::class;
  protected $profileInfoDataType = '';
  protected $queryType = RealtimeDataQuery::class;
  protected $queryDataType = '';
  
  public $rows;
  
  public $selfLink;
  
  public $totalResults;
  
  public $totalsForAllResults;

  
  public function setColumnHeaders($columnHeaders)
  {
    $this->columnHeaders = $columnHeaders;
  }
  
  public function getColumnHeaders()
  {
    return $this->columnHeaders;
  }
  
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
  
  public function setProfileInfo(RealtimeDataProfileInfo $profileInfo)
  {
    $this->profileInfo = $profileInfo;
  }
  
  public function getProfileInfo()
  {
    return $this->profileInfo;
  }
  
  public function setQuery(RealtimeDataQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTotalResults($totalResults)
  {
    $this->totalResults = $totalResults;
  }
  
  public function getTotalResults()
  {
    return $this->totalResults;
  }
  
  public function setTotalsForAllResults($totalsForAllResults)
  {
    $this->totalsForAllResults = $totalsForAllResults;
  }
  
  public function getTotalsForAllResults()
  {
    return $this->totalsForAllResults;
  }
}


class_alias(RealtimeData::class, 'Google_Service_Analytics_RealtimeData');
