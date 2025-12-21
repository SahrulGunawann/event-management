<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CustomAttribute extends \Google\Collection
{
  protected $collection_key = 'text';
  
  public $indexable;
  
  public $numbers;
  
  public $searchable;
  
  public $text;

  
  public function setIndexable($indexable)
  {
    $this->indexable = $indexable;
  }
  
  public function getIndexable()
  {
    return $this->indexable;
  }
  public function setNumbers($numbers)
  {
    $this->numbers = $numbers;
  }
  public function getNumbers()
  {
    return $this->numbers;
  }
  
  public function setSearchable($searchable)
  {
    $this->searchable = $searchable;
  }
  
  public function getSearchable()
  {
    return $this->searchable;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudRetailV2CustomAttribute::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CustomAttribute');
