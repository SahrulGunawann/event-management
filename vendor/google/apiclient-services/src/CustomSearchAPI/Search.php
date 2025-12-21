<?php


namespace Google\Service\CustomSearchAPI;

class Search extends \Google\Collection
{
  protected $collection_key = 'promotions';
  
  public $context;
  protected $itemsType = Result::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  protected $promotionsType = Promotion::class;
  protected $promotionsDataType = 'array';
  protected $queriesType = SearchQueries::class;
  protected $queriesDataType = '';
  protected $searchInformationType = SearchSearchInformation::class;
  protected $searchInformationDataType = '';
  protected $spellingType = SearchSpelling::class;
  protected $spellingDataType = '';
  protected $urlType = SearchUrl::class;
  protected $urlDataType = '';

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
  
  public function setQueries(SearchQueries $queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
  
  public function setSearchInformation(SearchSearchInformation $searchInformation)
  {
    $this->searchInformation = $searchInformation;
  }
  
  public function getSearchInformation()
  {
    return $this->searchInformation;
  }
  
  public function setSpelling(SearchSpelling $spelling)
  {
    $this->spelling = $spelling;
  }
  
  public function getSpelling()
  {
    return $this->spelling;
  }
  
  public function setUrl(SearchUrl $url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Search::class, 'Google_Service_CustomSearchAPI_Search');
