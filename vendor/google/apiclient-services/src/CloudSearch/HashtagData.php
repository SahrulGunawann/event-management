<?php


namespace Google\Service\CloudSearch;

class HashtagData extends \Google\Model
{
  
  public $searchText;

  
  public function setSearchText($searchText)
  {
    $this->searchText = $searchText;
  }
  
  public function getSearchText()
  {
    return $this->searchText;
  }
}


class_alias(HashtagData::class, 'Google_Service_CloudSearch_HashtagData');
