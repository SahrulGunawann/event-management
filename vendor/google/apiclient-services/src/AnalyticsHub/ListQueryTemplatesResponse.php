<?php


namespace Google\Service\AnalyticsHub;

class ListQueryTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'queryTemplates';
  
  public $nextPageToken;
  protected $queryTemplatesType = QueryTemplate::class;
  protected $queryTemplatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueryTemplates($queryTemplates)
  {
    $this->queryTemplates = $queryTemplates;
  }
  
  public function getQueryTemplates()
  {
    return $this->queryTemplates;
  }
}


class_alias(ListQueryTemplatesResponse::class, 'Google_Service_AnalyticsHub_ListQueryTemplatesResponse');
