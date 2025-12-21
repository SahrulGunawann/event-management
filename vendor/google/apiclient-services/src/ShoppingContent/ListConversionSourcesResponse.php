<?php


namespace Google\Service\ShoppingContent;

class ListConversionSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'conversionSources';
  protected $conversionSourcesType = ConversionSource::class;
  protected $conversionSourcesDataType = 'array';
  
  public $nextPageToken;

  
  public function setConversionSources($conversionSources)
  {
    $this->conversionSources = $conversionSources;
  }
  
  public function getConversionSources()
  {
    return $this->conversionSources;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListConversionSourcesResponse::class, 'Google_Service_ShoppingContent_ListConversionSourcesResponse');
