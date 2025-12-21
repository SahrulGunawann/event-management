<?php


namespace Google\Service\Kgsearch;

class SearchResponse extends \Google\Collection
{
  protected $collection_key = 'itemListElement';
  protected $internal_gapi_mappings = [
        "context" => "@context",
        "type" => "@type",
  ];
  
  public $context;
  
  public $type;
  
  public $itemListElement;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setItemListElement($itemListElement)
  {
    $this->itemListElement = $itemListElement;
  }
  
  public function getItemListElement()
  {
    return $this->itemListElement;
  }
}


class_alias(SearchResponse::class, 'Google_Service_Kgsearch_SearchResponse');
