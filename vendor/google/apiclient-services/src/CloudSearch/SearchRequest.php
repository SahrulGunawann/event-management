<?php


namespace Google\Service\CloudSearch;

class SearchRequest extends \Google\Collection
{
  protected $collection_key = 'facetOptions';
  protected $contextAttributesType = ContextAttribute::class;
  protected $contextAttributesDataType = 'array';
  protected $dataSourceRestrictionsType = DataSourceRestriction::class;
  protected $dataSourceRestrictionsDataType = 'array';
  protected $facetOptionsType = FacetOptions::class;
  protected $facetOptionsDataType = 'array';
  
  public $pageSize;
  
  public $query;
  protected $queryInterpretationOptionsType = QueryInterpretationOptions::class;
  protected $queryInterpretationOptionsDataType = '';
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  protected $sortOptionsType = SortOptions::class;
  protected $sortOptionsDataType = '';
  
  public $start;

  
  public function setContextAttributes($contextAttributes)
  {
    $this->contextAttributes = $contextAttributes;
  }
  
  public function getContextAttributes()
  {
    return $this->contextAttributes;
  }
  
  public function setDataSourceRestrictions($dataSourceRestrictions)
  {
    $this->dataSourceRestrictions = $dataSourceRestrictions;
  }
  
  public function getDataSourceRestrictions()
  {
    return $this->dataSourceRestrictions;
  }
  
  public function setFacetOptions($facetOptions)
  {
    $this->facetOptions = $facetOptions;
  }
  
  public function getFacetOptions()
  {
    return $this->facetOptions;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryInterpretationOptions(QueryInterpretationOptions $queryInterpretationOptions)
  {
    $this->queryInterpretationOptions = $queryInterpretationOptions;
  }
  
  public function getQueryInterpretationOptions()
  {
    return $this->queryInterpretationOptions;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setSortOptions(SortOptions $sortOptions)
  {
    $this->sortOptions = $sortOptions;
  }
  
  public function getSortOptions()
  {
    return $this->sortOptions;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(SearchRequest::class, 'Google_Service_CloudSearch_SearchRequest');
