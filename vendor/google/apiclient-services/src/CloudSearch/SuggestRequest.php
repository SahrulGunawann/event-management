<?php


namespace Google\Service\CloudSearch;

class SuggestRequest extends \Google\Collection
{
  protected $collection_key = 'dataSourceRestrictions';
  protected $dataSourceRestrictionsType = DataSourceRestriction::class;
  protected $dataSourceRestrictionsDataType = 'array';
  
  public $query;
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';

  
  public function setDataSourceRestrictions($dataSourceRestrictions)
  {
    $this->dataSourceRestrictions = $dataSourceRestrictions;
  }
  
  public function getDataSourceRestrictions()
  {
    return $this->dataSourceRestrictions;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
}


class_alias(SuggestRequest::class, 'Google_Service_CloudSearch_SuggestRequest');
