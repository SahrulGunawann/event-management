<?php


namespace Google\Service\Speech;

class Entry extends \Google\Model
{
  
  public $caseSensitive;
  
  public $replace;
  
  public $search;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
  
  public function setReplace($replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
  
  public function setSearch($search)
  {
    $this->search = $search;
  }
  
  public function getSearch()
  {
    return $this->search;
  }
}


class_alias(Entry::class, 'Google_Service_Speech_Entry');
