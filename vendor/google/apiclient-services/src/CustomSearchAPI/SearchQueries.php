<?php


namespace Google\Service\CustomSearchAPI;

class SearchQueries extends \Google\Collection
{
  protected $collection_key = 'request';
  protected $nextPageType = SearchQueriesNextPage::class;
  protected $nextPageDataType = 'array';
  protected $previousPageType = SearchQueriesPreviousPage::class;
  protected $previousPageDataType = 'array';
  protected $requestType = SearchQueriesRequest::class;
  protected $requestDataType = 'array';

  
  public function setNextPage($nextPage)
  {
    $this->nextPage = $nextPage;
  }
  
  public function getNextPage()
  {
    return $this->nextPage;
  }
  
  public function setPreviousPage($previousPage)
  {
    $this->previousPage = $previousPage;
  }
  
  public function getPreviousPage()
  {
    return $this->previousPage;
  }
  
  public function setRequest($request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(SearchQueries::class, 'Google_Service_CustomSearchAPI_SearchQueries');
