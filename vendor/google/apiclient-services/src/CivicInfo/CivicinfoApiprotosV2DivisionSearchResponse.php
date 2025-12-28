<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2DivisionSearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $kind;
  protected $resultsType = CivicinfoApiprotosV2DivisionSearchResult::class;
  protected $resultsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(CivicinfoApiprotosV2DivisionSearchResponse::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2DivisionSearchResponse');
